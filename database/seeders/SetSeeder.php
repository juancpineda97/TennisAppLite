<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reserva;
use App\Models\Set;

class SetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
	{
        // Genera 40 sets aleatorios
        for ($i = 0; $i < 40; $i++) {
            // Selecciono una reserva existente o creo una nueva si no hay reservas
            $reserva = Reserva::inRandomOrder()->first();

            if (!$reserva) {
                $reserva = Reserva::factory()->create();
                $num_sets = 0;
            } else {
                $num_sets = $reserva->sets()->count();
            }

			if($reserva->estado == 'Jugada') {
				Set::factory()->create([
					'reserva_id' => $reserva->id,
					'set_numero' => $num_sets + 1,
				]);
			}

        }
    }
}
