<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Reserva;
use App\Models\Set;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Set>
 */
class SetFactory extends Factory
{
	protected $model = Set::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'reserva_id' => 0,
            'set_numero' => $this->faker->numberBetween(1, 5),
            'resultado_local' => $this->faker->numberBetween(0, 7),
            'resultado_visitante' => $this->faker->numberBetween(0, 7),
        ];
    }
}
