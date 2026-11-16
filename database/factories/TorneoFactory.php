<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Torneo>
 */
class TorneoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
		$admin = User::where('role', 'administrador')->inRandomOrder()->first();

        if (!$admin) {
            $admin = User::factory()->create([
                'role' => 'administrador'
            ]);
        }

        return [
            'nombre' => $this->faker->unique()->words(3, true),
            'creador_id' => $admin->id,
        ];
    }
}
