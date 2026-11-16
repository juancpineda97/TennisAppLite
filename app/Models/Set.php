<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Set extends Model
{
    use HasFactory;

	protected $fillable = [
        'reserva_id', 'set_numero', 'resultado_local', 'resultado_visitante'
    ];

	/**
	 * Obtener la reserva a la que pertenece el set
	 */
    public function reserva()
    {
        return $this->belongsTo(Reserva::class);
    }
}