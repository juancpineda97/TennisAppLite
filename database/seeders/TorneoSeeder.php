<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Torneo;
use App\Models\TorneoJugador;
use App\Models\TorneoPartido;

class TorneoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Torneo::factory()
            ->count(5)
            ->create()
            ->each(function (Torneo $torneo) {
                // Número de jugadores aleatorio: 2,4,8 o 16
                $numJugadores = collect([2,4,8,16])->random();

                for ($i = 0; $i < $numJugadores; $i++) {
                    TorneoJugador::factory()
                        ->create(['torneo_id' => $torneo->id]);
                }

                // Número de partidos iniciales = numJugadores / 2
                $numPartidos = intdiv($numJugadores, 2);

                for ($i = 0; $i < $numPartidos; $i++) {
                    TorneoPartido::factory()
                        ->create(['torneo_id' => $torneo->id]);
                }
        });
    }
}
