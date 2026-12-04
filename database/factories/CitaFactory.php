<?php

namespace Database\Factories;

use App\Models\Cita;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Cita> */
class CitaFactory extends Factory
{
    protected $model = Cita::class;

    public function definition(): array
    {
        $inicio = fake()->dateTimeBetween('+1 day', '+3 weeks');
        $servicio = fake()->randomElement(array_keys(Cita::SERVICIOS));

        return [
            'cliente' => fake()->name(),
            'telefono' => fake()->numerify('3#########'),
            'correo' => fake()->safeEmail(),
            'servicio' => $servicio,
            'inicio' => $inicio,
            'fin' => (clone $inicio)->modify('+'.Cita::SERVICIOS[$servicio]['minutos'].' minutes'),
            'estado' => 'pendiente',
            'notas' => fake()->optional()->sentence(),
        ];
    }
}
