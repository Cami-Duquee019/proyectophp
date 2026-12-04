<?php

namespace Tests\Feature;

use App\Models\Cita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
