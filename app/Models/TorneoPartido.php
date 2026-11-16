<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TorneoPartido extends Model
{
    use HasFactory;

	protected $fillable = [
        'torneo_id',
        'reserva_id',
		'participante_a_id',
		'participante_b_id',
		'ronda',
    ];


	/**
	 * Relación del partido con el torneo
	 */
	public function torneo(): BelongsTo
	{
		return $this->belongsTo(Torneo::class);
	}

	/**
	 * Relación del partido con la reserva
	 */
	public function reserva(): BelongsTo
	{
		return $this->belongsTo(Reserva::class, 'reserva_id');
	}

	/**
	 * Relación del partido con el participante A
	 */
	public function participanteA(): BelongsTo
	{
		return $this->belongsTo(TorneoJugador::class, 'participante_a_id');
	}

	/**
	 * Relación del partido con el participante B
	 */
	public function participanteB(): BelongsTo
	{
		return $this->belongsTo(TorneoJugador::class, 'participante_b_id');
	}
}
