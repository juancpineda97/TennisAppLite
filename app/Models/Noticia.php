<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Noticia extends Model
{
    use HasFactory;

	protected $fillable = [
        'user_id',
        'foto',
        'titulo',
        'texto',
    ];

	/**
	 * Relación de la noticia con el usuario
	 */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
} 