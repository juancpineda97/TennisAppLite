<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TorneoJugador extends Pivot
{

    use HasFactory;

    protected $table = 'torneo_jugador';

    protected $fillable = [
        'torneo_id',
        'user_id',
    ];

    /** Relación al usuario concreto */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Relación al torneo */
    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }
}
