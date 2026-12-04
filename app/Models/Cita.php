<?php

namespace App\Models;

use Database\Factories\CitaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cita extends Model
{
    /** @use HasFactory<CitaFactory> */
    use HasFactory;

    public const ESTADOS = ['pendiente', 'confirmada', 'completada', 'cancelada'];

    public const SERVICIOS = [
        'manicura' => ['nombre' => 'Manicura clásica', 'minutos' => 45, 'precio' => 25000],
        'semipermanente' => ['nombre' => 'Manicura semipermanente', 'minutos' => 75, 'precio' => 45000],
        'unas_acrilicas' => ['nombre' => 'Uñas acrílicas', 'minutos' => 120, 'precio' => 85000],
        'pedicura' => ['nombre' => 'Pedicura spa', 'minutos' => 60, 'precio' => 40000],
        'manicure_pedicure' => ['nombre' => 'Manicura + pedicura', 'minutos' => 105, 'precio' => 60000],
        'diseno' => ['nombre' => 'Diseño de uñas', 'minutos' => 30, 'precio' => 20000],
    ];

    protected $fillable = [
        'user_id', 'cliente', 'telefono', 'correo', 'servicio',
        'inicio', 'fin', 'estado', 'notas', 'confirmation_sent_at', 'reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'inicio' => 'datetime',
            'fin' => 'datetime',
            'confirmation_sent_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getServicioNombreAttribute(): string
    {
        return self::SERVICIOS[$this->servicio]['nombre'] ?? $this->servicio;
    }

    public function getEstadoNombreAttribute(): string
    {
        return ucfirst($this->estado);
    }
}
