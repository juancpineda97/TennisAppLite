<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\PistaCierre;
use App\Models\Pista;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PistaCierre>
 */
class PistaCierreFactory extends Factory
{

	protected $model = PistaCierre::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         // Obtén una pista existente o crea una nueva
        $pista = Pista::inRandomOrder()->first() ?? Pista::factory()->create();

		$year = Carbon::now()->year;
		$start = Carbon::createFromDate($year, 1, 1);
        $end = Carbon::createFromDate($year, 12, 31);

		// Obtiene todas las fechas de cierre existentes para la pista en el año actual
		$cerradas = PistaCierre::where('pista_id', $pista->id)
            ->whereYear('fecha_cierre', $year)
            ->pluck('fecha_cierre')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->all();

		// Revisa las fechas disponibles entre el 1 de enero y el 31 de diciembre	
		$periodo = Carbon::parse($start)->daysUntil($end);
        $disponibles = [];
        foreach ($periodo as $date) {
            if (!in_array($date->toDateString(), $cerradas)) {
                $disponibles[] = $date->toDateString();
            }
        }

		// Si no hay fechas disponibles, asigna null a fecha_cierre
		$fecha = empty($disponibles) ? null : $this->faker->randomElement($disponibles);
		
        return [
            'pista_id'     => $pista->id,
            'fecha_cierre' => $fecha,
            'motivo'       => $this->faker->sentence,
        ];
    }
}
