<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PistaHorario;

class PistaHorarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PistaHorario::factory()->count(30)->create();
    }
}