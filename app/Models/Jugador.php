<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jugador extends Model
{
    use HasFactory;

	protected $table = 'jugadores'; //Para que no use jugadors

	protected $fillable = [
        'nombre', 'email', 'user_id', 'reserva_id', 'es_local'
    ];

	/**
	 * Obtener la reserva a la que pertenece el jugador
	 */
    public function reserva()
    {
        return $this->belongsTo(Reserva::class);
    }

	/**
	 * Obtener el usuario de un jugador no invitado
	 * 
	 * @return User|null
	 */
	public function usuario()
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	/***************** OTROS MÉTODOS **********************/

	/**
	 * Método que dado un jugador, devuelve si es ganador, perdedor, empate o nulo del partido
	 * 
	 * @return string | null
	 */
	public function esGanador(): string | null
	{
		$rol = $this->es_local ? 'local' : 'visitante';

		$ganador = $this->reserva->calcularGanador();

		if ($ganador == null or $ganador == 'empate') {
			return $ganador;
		}

		return $ganador == $rol ? 'ganador' : 'perdedor';
	}
}