<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function (): void {
    $this->comment('La belleza comienza con el cuidado de ti.');
})->purpose('Mostrar una frase inspiradora');

Schedule::command('citas:enviar-recordatorios')->everyMinute()->withoutOverlapping(5);
