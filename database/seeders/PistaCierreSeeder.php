<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PistaCierre;

class PistaCierreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
		// Solo guardará las fechas de cierre que no existan en la base de datos
		// (que no tengan fecha_cierre nula)
        $cierres = PistaCierre::factory()->count(40)->make()
            // Solo fechas no nulas
            ->filter(fn($c) => !is_null($c->fecha_cierre))
            // Eliminar duplicados por pista_id y fecha
            ->unique(fn($c) => $c->pista_id . '-' . $c->fecha_cierre);

		$cierres->each->save();
    }
}