<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use App\Models\TorneoJugador;

class Torneo extends Model
{
    use HasFactory;

	protected $fillable = [
        'nombre',
        'creador_id',
    ];

	/**
	 * Relación de la pista con el creador del torneo
	 */
	public function creador()
    {
        return $this->belongsTo(User::class, 'creador_id');
    }

	/**
     * Jugadores inscritos (users) a este torneo, usando la tabla
     * 'torneo_jugador'
     */
    public function jugadores_torneo()
    {
        return $this->belongsToMany(User::class, 'torneo_jugador', 'torneo_id', 'user_id')
		->withTimestamps();
    }

	/**
	 * Relación de la pista con los partidos del torneo
	 */
	public function partidos(): HasMany
    {
        return $this->hasMany(TorneoPartido::class);
    }

	/***************** OTROS MÉTODOS **********************/

	/**
     * Comprueba si el torneo ha finalizado (sólo queda un partido en la última ronda
     * y ese partido ya tiene ganador). Si es así, devuelve el nombre del ganador;
     * en caso contrario, devuelve null.
     *
     * @return string|null
     */
    public function hayGanador(): ?string
    {
		$ganador = null;
        
		$ultimaRonda = $this->partidos()->max('ronda');
        $partidos = $this->partidos()->where('ronda', $ultimaRonda)->get();

        // Comprobamos si hay un único partido y si tiene un ganador
        if ($partidos->count() === 1) {
            $partido = $partidos->first();
            if ($partido->reserva and $partido->reserva->calcularGanador() !== null) {
				$ganadorReserva = $partido->reserva->calcularGanador();
                if($ganadorReserva === 'local'){
					$ganador = $partido->reserva->jugadores->where('es_local', true)->first()->nombre;
				}
				elseif($ganadorReserva === 'visitante'){
					$ganador = $partido->reserva->jugadores->where('es_local', false)->first()->nombre;
				}
            }
        }

        return $ganador;
    }
}
