<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
		/**
		 * Llamo a los seeders creados
		 */
        $this->call([
            UserSeeder::class,
			PistaSeeder::class,
			PistaHorarioSeeder::class,
            PistaCierreSeeder::class,
			ReservaSeeder::class,
			SetSeeder::class,
			JugadorSeeder::class,
			NoticiaSeeder::class,
            TorneoSeeder::class,
        ]);
    }
}
