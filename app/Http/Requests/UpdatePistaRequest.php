<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class UpdatePistaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => 'sometimes|required|string|max:255',
            'tipo' => 'sometimes|required|string|max:255',
            'coste' => 'sometimes|required|numeric',
			'duracion_reserva' => 'sometimes|required|integer|min:1',

            // Horarios de apertura: opcionales en update
            'horarios'                  => 'sometimes|array',
            'horarios.*.dia_semana'     => 'required_with:horarios|integer|between:0,6',
            'horarios.*.hora_apertura'  => 'required_with:horarios|date_format:H:i',
            'horarios.*.hora_cierre'    => 'required_with:horarios|date_format:H:i|after:horarios.*.hora_apertura',

            // Cierres puntuales: opcionales en update
            'cierres'                   => 'sometimes|array',
            'cierres.*.fecha_cierre'    => [
                'required_with:cierres',
                'date',
                'date_format:Y-m-d',
                'distinct',
            ],
            'cierres.*.motivo'          => 'nullable|string|max:255',
        ];
    }

    /**
     * Compruebo que la duración de la reserva no exceda el tiempo entre apertura y cierre.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
			// Obtengo la pista original
			$pistaOriginal = $this->route('pista');

			// Compruebo que la duracion de la reserva no exceda el tiempo entre apertura y cierre de cada tramo
			if ($this->filled(['horarios']) || $this->filled(['duracion_reserva'])) {
				
                $horarios = $this->input(
                    'horarios',
                    // mapeamos la relación a un array de sub-arrays (apertura, cierre, día)
                    $pistaOriginal->horarios
                        ->map(fn($h) => [
                            'dia_semana'    => $h->dia_semana,
                            'hora_apertura' => $h->hora_apertura,
                            'hora_cierre'   => $h->hora_cierre,
                        ])
                        ->all()
                );

				$duracion_reserva = $this->input(
					'duracion_reserva',
					$pistaOriginal->duracion_reserva
				);
                
				if($horarios) {
					foreach ($horarios as $horario) {
						[$hA, $mA] = explode(':', $horario['hora_apertura']);
						[$hC, $mC] = explode(':', $horario['hora_cierre']);
						$totalA = $hA * 60 + $mA;
						$totalC = $hC * 60 + $mC;
						$max = $totalC - $totalA;
						if ($max <= 0) {
							$validator->errors()->add('horarios.hora_cierre', 'La hora de cierre debe ser posterior a la de apertura.');
						} elseif ($duracion_reserva > $max) {
							$validator->errors()->add(
								'horarios.duracion_reserva',
								"La duración de la reserva no puede exceder {$max} minutos en el tramo de horas {$horario['hora_apertura']} - {$horario['hora_cierre']}."
							);
						}
					}
				}
			}

        });
    }
}
