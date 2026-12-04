<?php

namespace App\Http\Requests;

use App\Models\Cita;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreUpdateCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'cliente' => ['required', 'string', 'max:120'],
            'telefono' => ['required', 'string', 'max:30'],
            'correo' => ['required', 'email', 'max:255'],
            'servicio' => ['required', Rule::in(array_keys(Cita::SERVICIOS))],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'notas' => ['nullable', 'string', 'max:1000'],
        ];

        if ($this->user()?->isStaff()) {
            $rules['estado'] = ['sometimes', Rule::in(Cita::ESTADOS)];
        }

        return $rules;
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (count($validator->errors()) > 0 || !$this->filled(['fecha', 'hora', 'servicio'])) {
                    return;
                }

                $inicio = Carbon::parse($this->input('fecha').' '.$this->input('hora'));
                $fin = $inicio->copy()->addMinutes(Cita::SERVICIOS[$this->input('servicio')]['minutos']);

                if ($inicio->isPast()) {
                    $validator->errors()->add('hora', 'La hora debe ser posterior al momento actual.');

                    return;
                }

                $conflict = Cita::query()
                    ->where('estado', '!=', 'cancelada')
                    ->where('inicio', '<', $fin)
                    ->where('fin', '>', $inicio)
                    ->when($this->route('cita'), fn ($query, $cita) => $query->whereKeyNot($cita->getKey()))
                    ->exists();

                if ($conflict) {
                    $validator->errors()->add('hora', 'Ese horario ya está ocupado. Elige otra hora.');
                }
            },
        ];
    }
}
