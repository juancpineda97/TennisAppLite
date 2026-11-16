<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reserva;
use App\Models\Jugador;

class JugadorSeeder extends Seeder
{
    public function run()
    {
        // Obtengo todas las reservas
        $reservas = Reserva::all();

        foreach ($reservas as $reserva) {
			if($reserva->jugadores()->count() == 0) {
				if ($reserva->tipo_partido == 'individual') {
					// Creo 2 jugadores
					Jugador::factory()->create([
						'reserva_id' => $reserva->id,
						'es_local' => true,
					]);
					Jugador::factory()->create([
						'reserva_id' => $reserva->id,
						'es_local' => false,
					]);
				} else {
					// Creo 4 jugadores
					Jugador::factory()->create([
						'reserva_id' => $reserva->id,
						'es_local' => true,
					]);
					Jugador::factory()->create([
						'reserva_id' => $reserva->id,
						'es_local' => true,
					]);
					Jugador::factory()->create([
						'reserva_id' => $reserva->id,
						'es_local' => false,
					]);
					Jugador::factory()->create([
						'reserva_id' => $reserva->id,
						'es_local' => false,
					]);
				}
			}
        }
    }
}
