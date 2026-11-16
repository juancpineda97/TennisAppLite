<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Utils\Funciones;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
		// Usuarios creados con el factory
        User::factory()->count(10)->create();

		/** CREO MI USUARIO SI NO EXISTE YA */
		$user = User::where('email', 'juancpineda2@gmail.com')->first();

		if (!$user) {	
			User::create([
				'name' => 'Juan Carlos Pineda',
				'email' => 'juancpineda2@gmail.com',
				'password' => Hash::make('12345678'),
				'role' => 'administrador',
				'email_verified_at' => now(),
			]);
		}
    }
}
