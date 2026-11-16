<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Pista;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pista>
 */
class PistaFactory extends Factory
{

	protected $model = Pista::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->word,
            'tipo' => $this->faker->randomElement(['tierra', 'dura', 'hierba']),
            'coste' => $this->faker->randomFloat(2, 1, 10),
			'duracion_reserva' => $this->faker->randomElement([30, 45, 60, 90, 120]),
        ];
    }
}
