<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PistaCierre extends Model
{
    use HasFactory;

	protected $fillable = ['pista_id','fecha_cierre','motivo'];

    public function pista()
    {
        return $this->belongsTo(Pista::class);
    }
}
