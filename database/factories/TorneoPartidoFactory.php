<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Torneo;
use App\Models\TorneoJugador;
use Illuminate\Support\Arr;
use InvalidArgumentException;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TorneoPartido>
 */
class TorneoPartidoFactory extends Factory
{

    protected $model = \App\Models\TorneoPartido::class;

    protected static array $usedParticipants = [];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'torneo_id' => function() {
                return Torneo::inRandomOrder()->value('id')
                    ?? Torneo::factory()->create()->id;
            },

            'ronda' => 1,
            'reserva_id' => null,

            // 2) participante_a_id: coge un inscrito al torneo
            'participante_a_id' => function(array $attributes) {
                $torneoId = $attributes['torneo_id'];

                // Iniciar lista si no existe
                if (! isset(self::$usedParticipants[$torneoId])) {
                    self::$usedParticipants[$torneoId] = [];
                }

                // Todos los inscritos en ese torneo
                $inscritos = TorneoJugador::where('torneo_id', $torneoId)
                    ->pluck('id')
                    ->toArray();

                // Filtrar los ya usados en esta ronda
                $disponibles = array_diff($inscritos, self::$usedParticipants[$torneoId]);

                if (count($disponibles) < 2) {
                    throw new InvalidArgumentException(
                        "Debe haber al menos 2 jugadores libres en el torneo {$torneoId}"
                    );
                }

                // Elegir uno y marcarlo como usado
                $picked = Arr::random($disponibles);
                self::$usedParticipants[$torneoId][] = $picked;

                return $picked;
            },

            // 3) participante_b_id: coge otro inscrito distinto al anterior
            'participante_b_id' => function(array $attributes) {
                $torneoId = $attributes['torneo_id'];

                // Ya se inicializó al escoger A
                $inscritos = TorneoJugador::where('torneo_id', $torneoId)
                    ->pluck('id')
                    ->toArray();

                // Filtrar los ya usados (incluido A)
                $disponibles = array_diff($inscritos, self::$usedParticipants[$torneoId]);

                if (count($disponibles) < 1) {
                    throw new InvalidArgumentException(
                        "No hay suficientes jugadores libres para el torneo {$torneoId}"
                    );
                }

                // Elegir uno y marcarlo como usado
                $picked = Arr::random($disponibles);
                self::$usedParticipants[$torneoId][] = $picked;

                return $picked;
            },
        ];
    }
}
