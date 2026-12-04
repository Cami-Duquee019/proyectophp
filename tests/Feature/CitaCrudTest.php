<?php

namespace Tests\Feature;

use App\Mail\CitaConfirmadaMail;
use App\Models\Cita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CitaCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_a_guest_can_request_an_appointment(): void
    {
        $start = now()->addDays(2)->setTime(10, 0);

        $response = $this->post(route('citas.store'), [
            'cliente' => 'Camila Duque',
            'telefono' => '3001234567',
            'correo' => 'camila@example.com',
            'servicio' => 'manicura',
            'fecha' => $start->format('Y-m-d'),
            'hora' => $start->format('H:i'),
            'notas' => 'Diseño floral',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('citas', [
            'cliente' => 'Camila Duque',
            'servicio' => 'manicura',
            'estado' => 'pendiente',
            'inicio' => $start->format('Y-m-d H:i:s'),
            'fin' => $start->copy()->addMinutes(45)->format('Y-m-d H:i:s'),
        ]);
    }

    public function test_an_overlapping_appointment_is_rejected(): void
    {
        $start = Carbon::now()->addDays(3)->setTime(10, 0);
        Cita::factory()->create([
            'inicio' => $start,
            'fin' => $start->copy()->addMinutes(75),
            'servicio' => 'semipermanente',
            'estado' => 'confirmada',
        ]);

        $response = $this->from(route('citas.create'))->post(route('citas.store'), [
            'cliente' => 'Otra clienta',
            'telefono' => '3009876543',
            'correo' => 'otra@example.com',
            'servicio' => 'manicura',
            'fecha' => $start->format('Y-m-d'),
            'hora' => '10:30',
        ]);

        $response->assertRedirect(route('citas.create'));
        $response->assertSessionHasErrors('hora');
        $this->assertDatabaseCount('citas', 1);
    }

    public function test_adjacent_appointments_do_not_count_as_overlapping(): void
    {
        $start = Carbon::now()->addDays(3)->setTime(10, 0);
        Cita::factory()->create([
            'inicio' => $start,
            'fin' => $start->copy()->addMinutes(45),
            'servicio' => 'manicura',
        ]);

        $response = $this->post(route('citas.store'), [
            'cliente' => 'Siguiente clienta',
            'telefono' => '3009876543',
            'correo' => 'siguiente@example.com',
            'servicio' => 'manicura',
            'fecha' => $start->format('Y-m-d'),
            'hora' => '10:45',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseCount('citas', 2);
    }

    public function test_email_is_required_when_requesting_an_appointment(): void
    {
        $response = $this->post(route('citas.store'), [
            'cliente' => 'Camila Duque',
            'telefono' => '3001234567',
            'servicio' => 'manicura',
            'fecha' => now()->addDays(2)->format('Y-m-d'),
            'hora' => '11:00',
        ]);

        $response->assertSessionHasErrors('correo');
        $this->assertDatabaseCount('citas', 0);
    }

    public function test_confirmation_email_is_sent_only_when_a_staff_member_confirms_the_appointment(): void
    {
        Mail::fake();
        $staff = User::factory()->admin()->create();
        $inicio = now()->addDays(2)->setTime(10, 0);
        $cita = Cita::factory()->create([
            'correo' => 'camila@example.com',
            'servicio' => 'manicura',
            'inicio' => $inicio,
            'fin' => $inicio->copy()->addMinutes(45),
            'estado' => 'pendiente',
        ]);
        $datos = [
            'cliente' => $cita->cliente,
            'telefono' => $cita->telefono,
            'correo' => $cita->correo,
            'servicio' => $cita->servicio,
            'fecha' => $inicio->format('Y-m-d'),
            'hora' => $inicio->format('H:i'),
            'estado' => 'confirmada',
        ];

        $this->actingAs($staff)->put(route('citas.update', $cita), $datos)->assertRedirect(route('citas.show', $cita));
        $this->actingAs($staff)->put(route('citas.update', $cita), $datos)->assertRedirect(route('citas.show', $cita));

        Mail::assertSent(CitaConfirmadaMail::class, 1);
        Mail::assertSent(CitaConfirmadaMail::class, fn (CitaConfirmadaMail $mail): bool => $mail->hasTo('camila@example.com'));
        $this->assertNotNull($cita->fresh()->confirmation_sent_at);
    }

    public function test_invalid_service_is_rejected(): void
    {
        $response = $this->post(route('citas.store'), [
            'cliente' => 'Cliente',
            'telefono' => '3001234567',
            'servicio' => 'servicio-inexistente',
            'fecha' => now()->addDays(2)->format('Y-m-d'),
            'hora' => '11:00',
        ]);

        $response->assertSessionHasErrors('servicio');
        $this->assertDatabaseCount('citas', 0);
    }
}
