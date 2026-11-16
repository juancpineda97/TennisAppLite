<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Reserva extends Model
{
    use HasFactory;

	protected $fillable = [
        'user_id', 'pista_id', 'fecha_reserva', 'hora_inicio', 'hora_fin', 'tipo_partido', 'cancelada'
    ];

	/**
	 * Relación de la reserva con el usuario
	 */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

	/**
	 * Relación de la reserva con la pista
	 */
    public function pista()
    {
        return $this->belongsTo(Pista::class);
    }

	/**
	 * Relación de la reserva con los jugadores
	 */
    public function jugadores()
    {
        return $this->hasMany(Jugador::class);
    }

	/**
	 * Relación de la reserva con los sets
	 */
    public function sets()
    {
        return $this->hasMany(Set::class);
    }

	/**
	 * Relación de la reserva con el torneo
	 * a través del TorneoPartido
	 */
	public function torneoPartido()
	{
		return $this->hasOne(TorneoPartido::class, 'reserva_id');
	}

	/***************** OTROS MÉTODOS **********************/

	/**
	 * Dada una reserva, devuelve el ganador dependiendo de los sets
	 * 
	 * @return string | null
	 */
    public function calcularGanador() : string | null
    {
        $sets = $this->sets;

		if ($sets->count() == 0) {
			return null;
		}

		$ganador = null;

        $setsLocal = $sets->filter(function($set) {
            return $set->resultado_local > $set->resultado_visitante;
        })->count();

        $setsVisitante = $sets->filter(function($set) {
            return $set->resultado_local < $set->resultado_visitante;
        })->count();

        if ($setsLocal > $setsVisitante) {
            $ganador = 'local';
        } elseif ($setsLocal < $setsVisitante) {
            $ganador = 'visitante';
        } else {
            $ganador = 'empate';
        }

        return $ganador;
    }

	/**
	 * Devuelve el estado de la reserva
	 * 
	 * @return string
	 */
	public function getEstadoAttribute(): string
    {
        if ($this->cancelada) {
            return 'Cancelada';
        }

        $now = Carbon::now();

		$fechaReservaString = Carbon::parse($this->fecha_reserva)->format('Y-m-d');
		
        $fechaHoraInicio = Carbon::createFromFormat('Y-m-d H:i:s', $fechaReservaString . ' ' . $this->hora_inicio);
    	$fechaHoraFin = Carbon::createFromFormat('Y-m-d H:i:s', $fechaReservaString . ' ' . $this->hora_fin);

        if ($now->isBefore($fechaHoraInicio)) {
			return 'Pendiente';
		} elseif ($now->between($fechaHoraInicio, $fechaHoraFin)) {
			return 'En juego';
		} elseif ($now->isAfter($fechaHoraFin)) {
			return 'Jugada';
		} else {
			return 'Desconocido';
		}
    }
}