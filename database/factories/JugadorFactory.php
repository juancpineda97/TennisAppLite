<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Jugador;
use App\Models\Reserva;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Jugador>
 */
class JugadorFactory extends Factory
{
	protected $model = Jugador::class;

    public function definition()
    {
            $user = User::inRandomOrder()->first();
			if (!$user) {
				$user = User::factory()->create();
			}
            return [
                'nombre' => $user->name,
                'email' => $user->email,
				'user_id' => $user->id,
                'reserva_id' => 0,  // Esto se ajustará en el seeder
                'es_local' => $this->faker->boolean,
            ];
    }
}
