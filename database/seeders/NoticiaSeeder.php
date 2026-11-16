<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Noticia;

class NoticiaSeeder extends Seeder
{
    public function run(): void
    {
        Noticia::factory()->count(20)->create();
    }
}
