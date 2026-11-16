<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PistaHorario extends Model
{
    use HasFactory;

	protected $fillable = ['pista_id','dia_semana','hora_apertura','hora_cierre'];

	/**
	 * Relación del horario con la pista
	 */
	public function pista()
    {
        return $this->belongsTo(Pista::class);
    }
}
