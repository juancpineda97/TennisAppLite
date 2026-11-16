<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\PistaHorario;
use Carbon\Carbon;
use App\Models\Pista;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PistaHorario>
 */
class PistaHorarioFactory extends Factory
{

	protected $model = PistaHorario::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         // Obtén una pista existente o crea una nueva
        $pista = Pista::inRandomOrder()->first() ?? Pista::factory()->create();

        // Genera un día de la semana aleatorio (0=domingo ... 6=sábado)
        $dia = $this->faker->numberBetween(0, 6);

        // Hora de apertura aleatoria entre 6:00 y 18:00
        $apertura = Carbon::createFromTime(
            $this->faker->numberBetween(6, 18),
            0,
            0
        );

        // Hora de cierre, al menos 1h después, hasta las 23:00
        $cierre = (clone $apertura)->setHour(
            $this->faker->numberBetween(
                $apertura->hour + 1,
                23
            )
        );

        return [
            'pista_id'      => $pista->id,
            'dia_semana'    => $dia,
            'hora_apertura' => $apertura->format('H:i:s'),
            'hora_cierre'   => $cierre->format('H:i:s'),
        ];
    }
}
