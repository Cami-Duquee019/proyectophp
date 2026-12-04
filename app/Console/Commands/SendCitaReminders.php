<?php

namespace App\Console\Commands;

use App\Mail\RecordatorioCitaMail;
use App\Models\Cita;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendCitaReminders extends Command
{
    protected $signature = 'citas:enviar-recordatorios';

    protected $description = 'Envía recordatorios para las citas confirmadas dentro de las próximas 24 horas';

    public function handle(): int
    {
        $citas = Cita::query()
            ->where('estado', 'confirmada')
            ->whereNotNull('correo')
            ->whereNull('reminder_sent_at')
            ->where('inicio', '>', now())
            ->where('inicio', '<=', now()->addDay())
            ->orderBy('inicio')
            ->get();

        foreach ($citas as $cita) {
            Mail::to($cita->correo)->send(new RecordatorioCitaMail($cita));
            $cita->forceFill(['reminder_sent_at' => now()])->save();
        }

        $this->info('Recordatorios enviados: '.$citas->count());

        return self::SUCCESS;
    }
}
