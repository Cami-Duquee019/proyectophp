<?php

namespace Tests\Feature;

use App\Mail\RecordatorioCitaMail;
use App\Models\Cita;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendCitaRemindersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-12-04 09:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_sends_one_reminder_for_a_confirmed_appointment_within_24_hours(): void
    {
        Mail::fake();
        $confirmed = Cita::factory()->create([
            'correo' => 'client@example.com',
            'inicio' => now()->addHours(12),
            'estado' => 'confirmada',
        ]);
        $pending = Cita::factory()->create([
            'inicio' => now()->addHours(2),
            'estado' => 'pendiente',
        ]);
        $cancelled = Cita::factory()->create([
            'inicio' => now()->addHours(3),
            'estado' => 'cancelada',
        ]);
        $tooEarly = Cita::factory()->create([
            'inicio' => now()->addHours(25),
            'estado' => 'confirmada',
        ]);

        $this->artisan('citas:enviar-recordatorios')->assertExitCode(0);

        Mail::assertSent(RecordatorioCitaMail::class, 1);
        Mail::assertSent(RecordatorioCitaMail::class, fn (RecordatorioCitaMail $mail): bool => $mail->hasTo('client@example.com'));
        $this->assertNotNull($confirmed->fresh()->reminder_sent_at);
        $this->assertNull($pending->fresh()->reminder_sent_at);
        $this->assertNull($cancelled->fresh()->reminder_sent_at);
        $this->assertNull($tooEarly->fresh()->reminder_sent_at);

        $this->artisan('citas:enviar-recordatorios')->assertExitCode(0);
        Mail::assertSent(RecordatorioCitaMail::class, 1);
    }
}
