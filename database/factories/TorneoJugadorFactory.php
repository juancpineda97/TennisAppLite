<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Torneo;
use App\Models\TorneoJugador;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TorneoJugador>
 */
class TorneoJugadorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'torneo_id' => function () {
                return Torneo::inRandomOrder()->value('id')
                    ?? Torneo::factory()->create()->id;
            },

            'user_id' => function (array $attributes) {
                // Obtener el ID del torneo del atributo por si se ha pasado
                // al llamar al factory
                $torneoId = $attributes['torneo_id'];

                $inscritosIds = TorneoJugador::where('torneo_id', $torneoId)
                    ->pluck('user_id')
                    ->toArray();

                $usuariosTotales = User::get()->pluck('id')->toArray();

                if (empty(array_diff($usuariosTotales, $inscritosIds))) {
                    // Si no hay usuarios disponibles, crear uno nuevo
                    return User::factory()->create(['role' => 'cliente'])->id;
                }
                else{
                    // Si hay usuarios disponibles, elegir uno al azar
                    $userId = User::whereNotIn('id', $inscritosIds)
                        ->inRandomOrder()
                        ->value('id');

                    return $userId;
                }
            },
        ];
    }
}
