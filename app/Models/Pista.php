<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pista extends Model
{
    use HasFactory;

	protected $fillable = [
        'nombre', 'tipo', 'coste', 'duracion_reserva'
    ];

	/**
	 * Relación de la pista con las reservas
	 */
    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

	/**
	 * Relación de la pista con los horarios
	 */
	public function horarios()
	{
		return $this->hasMany(PistaHorario::class);
	}

	/**
	 * Relación de la pista con los cierres
	 */
	public function cierres()
	{
		return $this->hasMany(PistaCierre::class);
	}

	/**
     * Obtener reservas del día de hoy.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getReservasDeHoy()
    {
        $hoy = Carbon::today();
        return $this->reservas()->whereDate('fecha_reserva', $hoy)->get();
    }

	/**
     * Obtener reservas anteriores paginadas.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getReservasAnteriores(int $perPage = 5)
    {
        $hoy = Carbon::today();
        return $this->reservas()
                    ->whereDate('fecha_reserva', '<', $hoy)
                    ->orderBy('fecha_reserva', 'desc')
                    ->paginate($perPage);
    }

	/**
     * Obtener reservas futuras paginadas.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getReservasFuturas(int $perPage = 5)
    {
        $hoy = Carbon::today();
        return $this->reservas()
                    ->whereDate('fecha_reserva', '>', $hoy)
                    ->orderBy('fecha_reserva', 'asc')
                    ->paginate($perPage);
    }

	/**
	 * Obtener horarios disponibles de la pista para una fecha.
	 * Si una franja horaria está reservada, se agrega al array de horarios
	 * con el campo 'reservada' en true.
	 *
	 * @param string $fecha
	 * @return array ['horarios' => [], 'hayReservasDisponibles' => bool]
	 */
	public function getDisponibilidades(string $fecha): array
	{
		// 1) ¿Cierre puntual todo el día?
		if ($this->cierres()->where('fecha_cierre', $fecha)->exists()) {
			return ['horarios' => [], 'hayReservasDisponibles' => false];
		}

		$slotsMap = [];
		$hayDisp  = false;
		$duracion = $this->duracion_reserva; // en minutos

		// 2) Carga todas las reservas del día como rangos
		$reservasDelDia = $this->reservas()
			->whereDate('fecha_reserva', $fecha)
			->where('cancelada', false)
			->get()
			->map(fn($r) => [
				'start' => Carbon::parse($r->hora_inicio),
				'end'   => Carbon::parse($r->hora_fin),
			]);
		
		// 3) Día de la semana 0=Lun…6=Dom
		$diaSemana = Carbon::parse($fecha)->dayOfWeekIso - 1;

		// 4) Recogemos todos los tramos de ese día
		$tramos = $this->horarios()
			->where('dia_semana', $diaSemana)
			->orderBy('hora_apertura')
			->get()
			->map(fn($t) => [
				'start' => Carbon::createFromFormat('H:i:s', $t->hora_apertura),
				'end'   => Carbon::createFromFormat('H:i:s', $t->hora_cierre),
			]);

		// Ajustar medianoche
		$tramos = $tramos->map(function($i) {
			if ($i['end']->hour === 0 && $i['end']->minute === 0) {
				$i['end']->hour(24);
			}
			return $i;
		});

		// 5) Fusionar intervalos solapados
		$intervalos = [];
		foreach ($tramos as $t) {
			if (empty($intervalos)) {
				$intervalos[] = ['start' => $t['start'], 'end' => $t['end']];
			} else {
				$last = &$intervalos[count($intervalos) - 1];
				// Si el tramo actual empieza antes o justo en el fin del último
				if ($t['start']->lte($last['end'])) {
					// lo fusionamos extendiendo el fin si hace falta
					if ($t['end']->gt($last['end'])) {
						$last['end'] = $t['end'];
					}
				} else {
					// no solapa, añadimos uno nuevo
					$intervalos[] = ['start' => $t['start'], 'end' => $t['end']];
				}
			}
		}

		// 6) Generar slots sobre cada intervalo fusionado
		foreach ($intervalos as $int) {
			for (
				$slot = $int['start']->copy();
				$slot->lte($int['end']->copy()->subMinutes($duracion));
				$slot->addMinutes($duracion)
			) {
				$hIn = $slot->format('H:i');
				$hFn = $slot->copy()->addMinutes($duracion)->format('H:i');
				
				// Omitir pasados si es hoy
				if ($fecha === Carbon::today()->toDateString()
					&& $hIn <= Carbon::now()->format('H:i')
				) {
					continue;
				}

				// 7) Comprobar solapamiento con *cualquiera* de las reservas
				$slotStart = $slot->copy();
				$slotEnd   = $slot->copy()->addMinutes($duracion);
				$reservada = $reservasDelDia->contains(fn($r) =>
					$r['start']->lt($slotEnd)    // la reserva empieza antes de que acabe el slot
					&& $r['end']->gt($slotStart)  // y la reserva acaba después de que empiece el slot
				);

				// 8) Insertar o actualizar en el mapa
				if (! isset($slotsMap[$hIn])) {
					$slotsMap[$hIn] = [
						'hora_inicio' => $hIn,
						'hora_fin'    => $hFn,
						'reservada'   => $reservada,
					];
					if (! $reservada) {
						$hayDisp = true;
					}
				} elseif ($reservada) {
					// si antes estaba libre y ahora lo vemos solapado, lo marcamos
					$slotsMap[$hIn]['reservada'] = true;
				}
			}
		}

		// 7) Restituir array ordenado
		$horarios = array_values($slotsMap);
		usort($horarios, fn($a, $b) => strcmp($a['hora_inicio'], $b['hora_inicio']));

		return [
			'horarios'               => $horarios,
			'hayReservasDisponibles' => $hayDisp,
		];
	}

	/**
	 * Obtener horarios disponibles de la pista para una fecha flexible
	 * Es decir, la última reserva será hasta la hora de cierre aunque no sea una hora completa.
	 *
	 * @param string $fecha
	 * @return array ['horarios' => [], 'hayReservasDisponibles' => bool]
	 */
	public function getDisponibilidadesFlexibles($fecha)
    {
        $horarios = [];
        $hayReservasDisponibles = false;

		$reservasDelDia = $this->reservas()->whereDate('fecha_reserva', $fecha)
        ->where('cancelada', false)
        ->get()->keyBy(function($item) {
            return date('H:i', strtotime($item->hora_inicio));
        });

		$horaCierre = strtotime($this->hora_cierre);
		$ultimaFranjaAgregada = false;

        for ($hora = strtotime($this->hora_apertura); $hora < $horaCierre; $hora += 3600) {
            $horaInicio = date('H:i', $hora);
            $horaFin = date('H:i', min($hora + 3600, $horaCierre));

            if ($fecha === now()->format('Y-m-d') && $horaInicio <= now()->format('H:i')) {
                continue;
            }

            // Verificar si la franja está reservada usando el array de reservas del día
        	$reservaExistente = $reservasDelDia->has($horaInicio);

            $horarios[] = [
                'hora_inicio' => $horaInicio,
                'hora_fin' => $horaFin,
                'reservada' => $reservaExistente,
            ];

            if (!$reservaExistente) {
                $hayReservasDisponibles = true;
            }

			// Si la franja final coincide con la hora de cierre, marcar como agregada y terminar el bucle
			if ($horaFin == date('H:i', $horaCierre)) {
				$ultimaFranjaAgregada = true;
				break;
			}
        }

		// Si no se ha agregado la última franja horaria, agregarla aquí
		if (!$ultimaFranjaAgregada) {
			$ultimaHoraInicio = date('H:i', $hora);
			if ($ultimaHoraInicio < date('H:i', $horaCierre)) {
				$ultimaHoraFin = date('H:i', $horaCierre);
	
				// Verificar si la última franja está reservada
				$reservaExistente = $reservasDelDia->has($ultimaHoraInicio);
	
				$horarios[] = [
					'hora_inicio' => $ultimaHoraInicio,
					'hora_fin' => $ultimaHoraFin,
					'reservada' => $reservaExistente,
				];
	
				if (!$reservaExistente) {
					$hayReservasDisponibles = true;
				}
			}
		}

        return [
            'horarios' => $horarios,
            'hayReservasDisponibles' => $hayReservasDisponibles,
        ];
    }


	/**
     * Devuelve true si la pista está abierta en este momento,
     * false si está cerrada por horario o por cierre puntual.
	 * 
	 * @return bool
     */
    public function estaAbierta(): bool
    {
        $now   = Carbon::now();
        $hoy   = $now->toDateString();
        $hora  = $now->format('H:i');

        // Mapeo día ISO (1=Lun … 7=Dom) a nuestro 0=Lun … 6=Dom
        $diaSemana = $now->dayOfWeek - 1;

        // Si hoy está en cierres puntuales, está cerrada
        if ($this->cierres()->where('fecha_cierre', $hoy)->exists()) {
            return false;
        }

        // Buscar todos los tramos de hoy
        $tramosHoy = $this->horarios()
                         ->where('dia_semana', $diaSemana)
                         ->get();

        // Si no hay tramos definidos para hoy, está cerrada
        if ($tramosHoy->isEmpty()) {
            return false;
        }

        // Comprobar si la hora actual entra en alguno de los tramos
        foreach ($tramosHoy as $t) {
            $ap = Carbon::parse($t->hora_apertura);
            $ci = Carbon::parse($t->hora_cierre);
            if ($now->between($ap, $ci)) {
                return true;
            }
        }

		// Si no ha entrado en ninguno de los tramos, está cerrada
        return false;
    }
}