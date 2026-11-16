<?php

namespace Tests\Unit;

use App\Models\Jugador;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\Torneo;
use App\Models\User;
use App\Models\Pista;
use App\Models\Reserva;
use App\Models\Set;
use App\Models\TorneoJugador;
use App\Models\TorneoPartido;
use Illuminate\Support\Facades\DB;


class TorneoTest extends TestCase
{
    use RefreshDatabase, WithFaker;

	/**
	 * Test de la función hayGanador sin partidos de torneo.
	 */
	public function test_hay_ganador_sin_partidos_de_torneo()
	{
		$user_jugador1 = User::factory()->create([
			'role' => 'cliente',
		]);

		$user_jugador2 = User::factory()->create([
			'role' => 'cliente',
		]);

		$user_jugador3 = User::factory()->create([
			'role' => 'cliente',
		]);

		$user_jugador4 = User::factory()->create([
			'role' => 'cliente',
		]);
		
		/** @var \App\Models\User $userAdmin */
		$userAdmin = User::factory()->create([
			'role' => 'administrador',
		]);
		$this->actingAs($userAdmin);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$torneo = Torneo::factory()->create([
			'creador_id' => $userAdmin->id,
		]);
		
		$this->assertNull($torneo->hayGanador());
	}

	
	/**
	 * Test de la función hayGanador sin reserva.
	 */
	public function test_hay_ganador_sin_reserva()
	{
		$user_jugador1 = User::factory()->create([
			'role' => 'cliente',
		]);

		$user_jugador2 = User::factory()->create([
			'role' => 'cliente',
		]);
		
		/** @var \App\Models\User $userAdmin */
		$userAdmin = User::factory()->create([
			'role' => 'administrador',
		]);
		$this->actingAs($userAdmin);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$torneo = Torneo::factory()->create([
			'creador_id' => $userAdmin->id,
		]);

		$jugador_torneo_1 = TorneoJugador::factory()->create([
			'torneo_id' => $torneo->id,
			'user_id' => $user_jugador1->id,
		]);

		$jugador_torneo_2 = TorneoJugador::factory()->create([
			'torneo_id' => $torneo->id,
			'user_id' => $user_jugador2->id,
		]);

		$jugador_torneo_1_id = DB::table('torneo_jugador')->where('torneo_id', $torneo->id)
			->where('user_id', $user_jugador1->id)
			->value('id');

		$jugador_torneo_2_id = DB::table('torneo_jugador')->where('torneo_id', $torneo->id)
			->where('user_id', $user_jugador2->id)
			->value('id');

		TorneoPartido::factory()->create([
			'torneo_id' => $torneo->id,
			'reserva_id' => null,
			'participante_a_id' => $jugador_torneo_1_id,
			'participante_b_id' => $jugador_torneo_2_id,
		]);

		$this->assertDatabaseHas('torneo_partidos', [
			'torneo_id' => $torneo->id,
			'reserva_id' => null,
			'participante_a_id' => $jugador_torneo_1_id,
			'participante_b_id' => $jugador_torneo_2_id,
		]);
		
		$this->assertNull($torneo->hayGanador());
	}


	/**
	 * Test de la función hayGanador con reserva sin jugar.
	 */
	public function test_hay_ganador_con_reserva_sin_jugar(){
		
		$user_jugador1 = User::factory()->create([
			'role' => 'cliente',
		]);

		$user_jugador2 = User::factory()->create([
			'role' => 'cliente',
		]);
		
		/** @var \App\Models\User $userAdmin */
		$userAdmin = User::factory()->create([
			'role' => 'administrador',
		]);
		$this->actingAs($userAdmin);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$reserva1 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDay()->format('Y-m-d'),
			'user_id' => $userAdmin->id,
		]);

		$torneo = Torneo::factory()->create([
			'creador_id' => $userAdmin->id,
		]);

		$jugador_torneo_1 = TorneoJugador::factory()->create([
			'torneo_id' => $torneo->id,
			'user_id' => $user_jugador1->id,
		]);

		$jugador_torneo_2 = TorneoJugador::factory()->create([
			'torneo_id' => $torneo->id,
			'user_id' => $user_jugador2->id,
		]);

		$jugador_torneo_1_id = DB::table('torneo_jugador')->where('torneo_id', $torneo->id)
			->where('user_id', $user_jugador1->id)
			->value('id');
		
		$jugador_torneo_2_id = DB::table('torneo_jugador')->where('torneo_id', $torneo->id)
			->where('user_id', $user_jugador2->id)
			->value('id');

		TorneoPartido::factory()->create([
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva1->id,
			'participante_a_id' => $jugador_torneo_1_id,
			'participante_b_id' => $jugador_torneo_2_id,
		]);

		Jugador::factory()->create([
			'nombre' => $user_jugador1->name,
			'email' => $user_jugador1->email,
			'user_id' => $user_jugador1->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		Jugador::factory()->create([
			'nombre' => $user_jugador2->name,
			'email' => $user_jugador2->email,
			'user_id' => $user_jugador2->id,
			'reserva_id' => $reserva1->id,
			'es_local' => false,
		]);

		$this->assertDatabaseHas('torneo_partidos', [
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva1->id,
			'participante_a_id' => $jugador_torneo_1_id,
			'participante_b_id' => $jugador_torneo_2_id,
		]);
		
		$this->assertNull($torneo->hayGanador());		
	}

	
	/**
	 * Test de la función hayGanador con reserva sin resultado.
	 */
	public function test_hay_ganador_con_reserva_sin_resultado(){

		$user_jugador1 = User::factory()->create([
			'role' => 'cliente',
		]);

		$user_jugador2 = User::factory()->create([
			'role' => 'cliente',
		]);
		
		/** @var \App\Models\User $userAdmin */
		$userAdmin = User::factory()->create([
			'role' => 'administrador',
		]);
		$this->actingAs($userAdmin);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$reserva1 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'user_id' => $userAdmin->id,
		]);

		$torneo = Torneo::factory()->create([
			'creador_id' => $userAdmin->id,
		]);

		$jugador_torneo_1 = TorneoJugador::factory()->create([
			'torneo_id' => $torneo->id,
			'user_id' => $user_jugador1->id,
		]);

		$jugador_torneo_2 = TorneoJugador::factory()->create([
			'torneo_id' => $torneo->id,
			'user_id' => $user_jugador2->id,
		]);

		$jugador_torneo_1 = DB::table('torneo_jugador')->where('torneo_id', $torneo->id)
			->where('user_id', $user_jugador1->id)
			->value('id');

		$jugador_torneo_2 = DB::table('torneo_jugador')->where('torneo_id', $torneo->id)
			->where('user_id', $user_jugador2->id)
			->value('id');

		TorneoPartido::factory()->create([
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva1->id,
			'participante_a_id' => $jugador_torneo_1,
			'participante_b_id' => $jugador_torneo_2,
		]);

		Jugador::factory()->create([
			'nombre' => $user_jugador1->name,
			'email' => $user_jugador1->email,
			'user_id' => $user_jugador1->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		Jugador::factory()->create([
			'nombre' => $user_jugador2->name,
			'email' => $user_jugador2->email,
			'user_id' => $user_jugador2->id,
			'reserva_id' => $reserva1->id,
			'es_local' => false,
		]);

		$this->assertDatabaseHas('torneo_partidos', [
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva1->id,
			'participante_a_id' => $jugador_torneo_1,
			'participante_b_id' => $jugador_torneo_2,
		]);
		
		$this->assertNull($torneo->hayGanador());		
	}


	/**
	 * Test de la función hayGanador con ganador local.
	 */
	public function test_hay_ganador_con_ganador_local(){
		$user_jugador1 = User::factory()->create([
			'role' => 'cliente',
		]);

		$user_jugador2 = User::factory()->create([
			'role' => 'cliente',
		]);

		/** @var \App\Models\User $userAdmin */
		$userAdmin = User::factory()->create([
			'role' => 'administrador',
		]);
		$this->actingAs($userAdmin);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$reserva1 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'user_id' => $userAdmin->id,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		$torneo = Torneo::factory()->create([
			'creador_id' => $userAdmin->id,
		]);

		$jugador_torneo_1 = TorneoJugador::factory()->create([
			'torneo_id' => $torneo->id,
			'user_id' => $user_jugador1->id,
		]);

		$jugador_torneo_2 = TorneoJugador::factory()->create([
			'torneo_id' => $torneo->id,
			'user_id' => $user_jugador2->id,
		]);

		$jugador_torneo_1_id = DB::table('torneo_jugador')->where('torneo_id', $torneo->id)
			->where('user_id', $user_jugador1->id)
			->value('id');

		$jugador_torneo_2_id = DB::table('torneo_jugador')->where('torneo_id', $torneo->id)
			->where('user_id', $user_jugador2->id)
			->value('id');

		$torneoPartido = TorneoPartido::factory()->create([
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva1->id,
			'participante_a_id' => $jugador_torneo_1_id,
			'participante_b_id' => $jugador_torneo_2_id,
		]);

		$jugadorReserva1 = Jugador::factory()->create([
			'nombre' => $user_jugador1->name,
			'email' => $user_jugador1->email,
			'user_id' => $user_jugador1->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		$jugadorReserva2 = Jugador::factory()->create([
			'nombre' => $user_jugador2->name,
			'email' => $user_jugador2->email,
			'user_id' => $user_jugador2->id,
			'reserva_id' => $reserva1->id,
			'es_local' => false,
		]);

		$this->assertDatabaseHas('torneo_partidos', [
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva1->id,
			'participante_a_id' => $jugador_torneo_1_id,
			'participante_b_id' => $jugador_torneo_2_id,
		]);

		$ganador = $torneo->hayGanador();

		$this->assertEquals($jugador_torneo_1->user->name, $ganador);
		$this->assertNotEquals($jugador_torneo_2->user->name, $ganador);
		$this->assertNotNull($ganador);
	}

	
	/**
	 * Test de la función hayGanador con ganador visitante.
	 */
	public function test_hay_ganador_con_ganador_visitante(){
		$user_jugador1 = User::factory()->create([
			'role' => 'cliente',
		]);

		$user_jugador2 = User::factory()->create([
			'role' => 'cliente',
		]);

		/** @var \App\Models\User $userAdmin */
		$userAdmin = User::factory()->create([
			'role' => 'administrador',
		]);
		$this->actingAs($userAdmin);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$reserva1 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'user_id' => $userAdmin->id,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 7,
		]);

		$torneo = Torneo::factory()->create([
			'creador_id' => $userAdmin->id,
		]);

		$jugador_torneo_1 = TorneoJugador::factory()->create([
			'torneo_id' => $torneo->id,
			'user_id' => $user_jugador1->id,
		]);

		$jugador_torneo_2 = TorneoJugador::factory()->create([
			'torneo_id' => $torneo->id,
			'user_id' => $user_jugador2->id,
		]);

		$jugador_torneo_1_id = DB::table('torneo_jugador')->where('torneo_id', $torneo->id)
			->where('user_id', $user_jugador1->id)
			->value('id');

		$jugador_torneo_2_id = DB::table('torneo_jugador')->where('torneo_id', $torneo->id)
			->where('user_id', $user_jugador2->id)
			->value('id');

		$torneoPartido = TorneoPartido::factory()->create([
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva1->id,
			'participante_a_id' => $jugador_torneo_1_id,
			'participante_b_id' => $jugador_torneo_2_id,
		]);

		$jugadorReserva1 = Jugador::factory()->create([
			'nombre' => $user_jugador1->name,
			'email' => $user_jugador1->email,
			'user_id' => $user_jugador1->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		$jugadorReserva2 = Jugador::factory()->create([
			'nombre' => $user_jugador2->name,
			'email' => $user_jugador2->email,
			'user_id' => $user_jugador2->id,
			'reserva_id' => $reserva1->id,
			'es_local' => false,
		]);

		$this->assertDatabaseHas('torneo_partidos', [
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva1->id,
			'participante_a_id' => $jugador_torneo_1_id,
			'participante_b_id' => $jugador_torneo_2_id,
		]);

		$ganador = $torneo->hayGanador();

		$this->assertEquals($jugador_torneo_2->user->name, $ganador);
		$this->assertNotEquals($jugador_torneo_1->user->name, $ganador);
		$this->assertNotNull($ganador);
	}

		
	/**
	 * Test de la función hayGanador con empate.
	 */
	public function test_hay_ganador_con_empate(){
		$user_jugador1 = User::factory()->create([
			'role' => 'cliente',
		]);

		$user_jugador2 = User::factory()->create([
			'role' => 'cliente',
		]);

		/** @var \App\Models\User $userAdmin */
		$userAdmin = User::factory()->create([
			'role' => 'administrador',
		]);
		$this->actingAs($userAdmin);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$reserva1 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'user_id' => $userAdmin->id,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		$torneo = Torneo::factory()->create([
			'creador_id' => $userAdmin->id,
		]);

		$jugador_torneo_1 = TorneoJugador::factory()->create([
			'torneo_id' => $torneo->id,
			'user_id' => $user_jugador1->id,
		]);

		$jugador_torneo_2 = TorneoJugador::factory()->create([
			'torneo_id' => $torneo->id,
			'user_id' => $user_jugador2->id,
		]);

		$jugador_torneo_1_id = DB::table('torneo_jugador')->where('torneo_id', $torneo->id)
			->where('user_id', $user_jugador1->id)
			->value('id');

		$jugador_torneo_2_id = DB::table('torneo_jugador')->where('torneo_id', $torneo->id)
			->where('user_id', $user_jugador2->id)
			->value('id');

		$torneoPartido = TorneoPartido::factory()->create([
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva1->id,
			'participante_a_id' => $jugador_torneo_1_id,
			'participante_b_id' => $jugador_torneo_2_id,
		]);

		$jugadorReserva1 = Jugador::factory()->create([
			'nombre' => $user_jugador1->name,
			'email' => $user_jugador1->email,
			'user_id' => $user_jugador1->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		$jugadorReserva2 = Jugador::factory()->create([
			'nombre' => $user_jugador2->name,
			'email' => $user_jugador2->email,
			'user_id' => $user_jugador2->id,
			'reserva_id' => $reserva1->id,
			'es_local' => false,
		]);

		$this->assertDatabaseHas('torneo_partidos', [
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva1->id,
			'participante_a_id' => $jugador_torneo_1_id,
			'participante_b_id' => $jugador_torneo_2_id,
		]);

		$ganador = $torneo->hayGanador();

		$this->assertNull($ganador);
	}
}
