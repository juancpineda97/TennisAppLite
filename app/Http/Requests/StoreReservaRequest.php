<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Pista;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StoreReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
			'user_id' => 'required|exists:users,id',
            'pista_id' => 'required|exists:pistas,id',
            'fecha_reserva' => 'required|date|after_or_equal:today',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
            'tipo_partido' => 'nullable|in:individual,dobles',
			'cancelada' => 'boolean',
			'torneo_id' => 'nullable|exists:torneos,id',
			'partido_id' => 'nullable|exists:torneo_partidos,id',
			'participante_local_id' => 'nullable|exists:users,id',
			'participante_visitante_id' => 'nullable|exists:users,id',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'user_id' => Auth::id(),
			'tipo_partido' => null,
            'cancelada' => false,
        ]);
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Si ya hay errores básicos, salimos
            if ($validator->errors()->any()) {
                return;
            }

            $pistaId = $this->input('pista_id');
            $fecha   = $this->input('fecha_reserva');
            $hIn     = $this->input('hora_inicio');
            $hFn     = $this->input('hora_fin');

            // 1) Cargamos la pista con relaciones necesarias
            $pista = Pista::with(['horarios','cierres'])->find($pistaId);
            if (! $pista) {
                $validator->errors()->add('pista_id', 'Pista no encontrada.');
                return;
            }

            // 2) Obtenemos las disponibilidades para esa fecha
            $disp = $pista->getDisponibilidades($fecha);

            // 3) Buscamos el slot exacto
            $slot = collect($disp['horarios'])->first(function($s) use ($hIn, $hFn) {
                return $s['hora_inicio'] === $hIn && $s['hora_fin'] === $hFn;
            });

            // 4) Validamos que exista y esté libre
            if (! $slot) {
                $validator->errors()->add(
                    'hora_inicio',
                    "El tramo {$hIn}–{$hFn} no está definido o no es válido."
                );
            } elseif ($slot['reservada']) {
                $validator->errors()->add(
                    'hora_inicio',
                    "El tramo {$hIn}–{$hFn} ya está reservado."
                );
            }
        });
    }
}