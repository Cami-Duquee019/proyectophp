<?php

namespace Tests\Feature;

use App\Models\Cita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_a_customer_cannot_view_another_customers_appointment(): void
    {
        $customer = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $appointment = Cita::factory()->create(['user_id' => $otherCustomer->id]);

        $this->actingAs($customer)
            ->get(route('citas.show', $appointment))
            ->assertForbidden();
    }

    public function test_staff_can_open_the_appointment_calendar(): void
    {
        $staff = User::factory()->recepcion()->create();

        $this->actingAs($staff)
            ->get(route('citas.calendario'))
            ->assertOk();
    }

    public function test_only_admins_can_manage_staff_accounts(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($customer)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk();
    }

    public function test_admin_dashboard_summarizes_non_cancelled_appointments_by_service_and_status_for_the_week(): void
    {
        $admin = User::factory()->admin()->create();
        $weekStart = now()->startOfWeek(Carbon::MONDAY);

        Cita::factory()->create([
            'servicio' => 'manicura',
            'estado' => 'pendiente',
            'inicio' => $weekStart->copy()->setTime(10, 0),
        ]);
        Cita::factory()->create([
            'servicio' => 'manicura',
            'estado' => 'confirmada',
            'inicio' => $weekStart->copy()->addDay()->setTime(10, 0),
        ]);
        Cita::factory()->create([
            'servicio' => 'pedicura',
            'estado' => 'completada',
            'inicio' => $weekStart->copy()->addDays(2)->setTime(10, 0),
        ]);
        Cita::factory()->create([
            'servicio' => 'manicura',
            'estado' => 'cancelada',
            'inicio' => $weekStart->copy()->addDays(3)->setTime(10, 0),
        ]);
        Cita::factory()->create([
            'servicio' => 'manicura',
            'estado' => 'confirmada',
            'inicio' => $weekStart->copy()->subDay()->setTime(10, 0),
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('resumenSemanal', function ($resumen): bool {
                return $resumen['manicura']['pendiente'] === 1
                    && $resumen['manicura']['confirmada'] === 1
                    && $resumen['manicura']['total'] === 2
                    && $resumen['pedicura']['completada'] === 1
                    && $resumen['pedicura']['total'] === 1;
            });
    }
}
