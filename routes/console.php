<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function (): void {
    $this->comment('La belleza comienza con el cuidado de ti.');
})->purpose('Mostrar una frase inspiradora');
