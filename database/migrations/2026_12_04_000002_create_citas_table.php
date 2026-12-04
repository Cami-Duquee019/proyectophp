<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('cliente', 120);
            $table->string('telefono', 30);
            $table->string('correo')->nullable();
            $table->string('servicio', 40);
            $table->dateTime('inicio');
            $table->dateTime('fin');
            $table->string('estado', 20)->default('pendiente')->index();
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index(['inicio', 'fin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
