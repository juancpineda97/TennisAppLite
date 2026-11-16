<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\User;
use App\Models\Reserva;
use App\Models\Jugador;
use App\Models\Pista;
use App\Models\Set;
use App\Models\PistaHorario;

class UserTest extends TestCase
{
    use RefreshDatabase, WithFaker;

	/**
	 * Test que comprueba que si se elimina un usuario, no se elimnan sus reservas
	 */
	public function test_reservas_no_se_eliminan_cuando_el_usuario_se_elimina()
    {
		$user = User::factory()->create();
		$pista = Pista::factory()->create();
		$reservas = Reserva::factory()->count(3)->create(['user_id' => $user->id , 'pista_id' => $pista->id]);

		$user->delete();

		foreach ($reservas as $reserva) {
			$this->assertDatabaseHas('reservas', ['id' => $reserva->id, 'user_id' => null]);
		}
	}

	/**
	 * Test que comprueba que si se elimina un usuario, no se elimnan sus partidos (Tabla Jugadores)
	 */
	public function test_partidos_no_se_eliminan_cuando_el_usuario_se_elimina()
	{
		$user = User::factory()->create();
		$pista = Pista::factory()->create();
		$reservas = Reserva::factory()->count(3)->create(['user_id' => $user->id , 'pista_id' => $pista->id]);

		foreach ($reservas as $reserva) {
			Jugador::factory()->create(['reserva_id' => $reserva->id, 'user_id' => $user->id]);
		}

		$user->delete();

		$jugadores = Jugador::all();

		foreach ($jugadores as $jugador) {
			$this->assertDatabaseHas('jugadores', ['id' => $jugador->id, 'user_id' => null]);
		}
	}

	/**
	 * Test que comprueba la función partidosGanados
	 */
	public function test_partidos_ganados()
	{
		$user = User::factory()->create();

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_anteayer = (now()->subDays(2)->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_anteayer,
			'hora_apertura' => '09:00',
			'hora_cierre' => '22:00',
		]);

		$reserva1 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(2),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva2 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(1),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva3 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva4 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva5 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(9),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'dobles',
			'cancelada' => false,
		]);

		$reserva6 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva7 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(10),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => true,
		]);

		//Sets Reserva 1
		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 3,
			'resultado_local' => 3,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 2
		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 7,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 3,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 3
		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 2,
			'resultado_local' => 4,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 3,
			'resultado_local' => 0,
			'resultado_visitante' => 0,
		]);

		//Sets Reserva 5

		Set::factory()->create([
			'reserva_id' => $reserva5->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 7,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva5->id,
			'set_numero' => 2,
			'resultado_local' => 4,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 6

		Set::factory()->create([
			'reserva_id' => $reserva6->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 2,
		]);

		//Sets Reserva 7

		Set::factory()->create([
			'reserva_id' => $reserva7->id,
			'set_numero' => 1,
			'resultado_local' => 1,
			'resultado_visitante' => 0,
		]);
		
		$jugador1 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		$jugador2 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva2->id,
			'es_local' => true,
		]);


		$jugador3 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva3->id,
			'es_local' => true,
		]);

		$jugador4 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva4->id,
			'es_local' => true,
		]);

		$jugador5 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva5->id,
			'es_local' => false,
		]);

		$jugador6 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva6->id,
			'es_local' => true,
		]);

		$jugador7 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva7->id,
			'es_local' => true,
		]);

		$reservasUsuarioGanadas = $user->partidosGanados();
		
		$this->assertEquals(2, $reservasUsuarioGanadas->count());
		$this->assertEquals($user->id, $reservasUsuarioGanadas->first()->user_id);
		$this->assertEquals($user->id, $reservasUsuarioGanadas->last()->user_id);
		$this->assertEquals($reserva1->id, $reservasUsuarioGanadas->first()->reserva->id);
		$this->assertEquals($reserva5->id, $reservasUsuarioGanadas->last()->reserva->id);
	}

	/**
	 * Test que comprueba la función partidosJugados
	 */
	public function test_partidos_jugados()
	{
		$user = User::factory()->create();

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_anteayer = (now()->subDays(2)->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_anteayer,
			'hora_apertura' => '09:00',
			'hora_cierre' => '22:00',
		]);

		$reserva1 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(2),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva2 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(1),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva3 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva4 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva5 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(9),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'dobles',
			'cancelada' => false,
		]);

		$reserva6 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva7 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(10),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => true,
		]);
		
		$jugador1 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		$jugador2 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva2->id,
			'es_local' => true,
		]);


		$jugador3 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva3->id,
			'es_local' => true,
		]);

		$jugador4 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva4->id,
			'es_local' => true,
		]);

		$jugador5 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva5->id,
			'es_local' => false,
		]);

		$jugador6 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva6->id,
			'es_local' => true,
		]);

		$jugador7 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva7->id,
			'es_local' => true,
		]);

		$reservasUsuarioJugadas = $user->partidosJugados();

		$this->assertEquals(5, $reservasUsuarioJugadas->count());
		$this->assertEquals($user->id, $reservasUsuarioJugadas->first()->user_id);
		$this->assertEquals($user->id, $reservasUsuarioJugadas->last()->user_id);
		$this->assertEquals($reserva1->id, $reservasUsuarioJugadas->first()->reserva->id);
		$this->assertEquals($reserva5->id, $reservasUsuarioJugadas->last()->reserva->id);
	}

	/**
	 * Test que comprueba la función setsGanados
	 */
	public function test_sets_ganados()
	{
		$user = User::factory()->create();

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_anteayer = (now()->subDays(2)->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_anteayer,
			'hora_apertura' => '09:00',
			'hora_cierre' => '22:00',
		]);

		$reserva1 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(2),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva2 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(1),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva3 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva4 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva5 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(9),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'dobles',
			'cancelada' => false,
		]);

		$reserva6 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva7 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(10),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => true,
		]);

		//Sets Reserva 1
		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 3,
			'resultado_local' => 3,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 2
		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 7,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 3,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 3
		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 2,
			'resultado_local' => 4,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 3,
			'resultado_local' => 0,
			'resultado_visitante' => 0,
		]);

		//Sets Reserva 5

		Set::factory()->create([
			'reserva_id' => $reserva5->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 7,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva5->id,
			'set_numero' => 2,
			'resultado_local' => 4,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 6

		Set::factory()->create([
			'reserva_id' => $reserva6->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 2,
		]);

		//Sets Reserva 7

		Set::factory()->create([
			'reserva_id' => $reserva7->id,
			'set_numero' => 1,
			'resultado_local' => 1,
			'resultado_visitante' => 0,
		]);
		
		$jugador1 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		$jugador2 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva2->id,
			'es_local' => true,
		]);


		$jugador3 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva3->id,
			'es_local' => true,
		]);

		$jugador4 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva4->id,
			'es_local' => true,
		]);

		$jugador5 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva5->id,
			'es_local' => false,
		]);

		$jugador6 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva6->id,
			'es_local' => true,
		]);

		$jugador7 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva7->id,
			'es_local' => true,
		]);

		$setsGanados = $user->setsGanados();

		$this->assertEquals(4, $setsGanados->count());
		$this->assertEquals($reserva1->id, $setsGanados->first()->reserva_id);
		$this->assertEquals($reserva5->id, $setsGanados->last()->reserva_id);
	}

	/**
	 * Test que comprueba la función ultimosPartidosJugados
	 */
	public function test_ultimos_partidos_jugados()
	{
		$user = User::factory()->create();

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDays(1)->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '09:00',
			'hora_cierre' => '22:00',
		]);

		$reserva1 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(1),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva2 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(2),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva3 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva4 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(4),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva5 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(5),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva6 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(6),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);


		//Sets Reserva 1
		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 3,
			'resultado_local' => 3,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 2
		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 7,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 3,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 3
		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 2,
			'resultado_local' => 4,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 3,
			'resultado_local' => 0,
			'resultado_visitante' => 0,
		]);

		//Set Reserva 4
		Set::factory()->create([
			'reserva_id' => $reserva4->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 5,
		]);

		//Set Reserva 5
		Set::factory()->create([
			'reserva_id' => $reserva5->id,
			'set_numero' => 1,
			'resultado_local' => 4,
			'resultado_visitante' => 6,
		]);

		//Set Reserva 6
		Set::factory()->create([
			'reserva_id' => $reserva6->id,
			'set_numero' => 1,
			'resultado_local' => 3,
			'resultado_visitante' => 3,
		]);

		
		$jugador1 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		$jugador2 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva2->id,
			'es_local' => true,
		]);


		$jugador3 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva3->id,
			'es_local' => true,
		]);

		$jugador4 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva4->id,
			'es_local' => true,
		]);

		$jugador5 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva5->id,
			'es_local' => true,
		]);

		$jugador6 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva6->id,
			'es_local' => true,
		]);

		$ultimosPartidosJugados = $user->ultimosPartidosJugados();

		$this->assertEquals(5, $ultimosPartidosJugados->count());
		$this->assertEquals($reserva1->id, $ultimosPartidosJugados->first()->reserva->id);
		$this->assertEquals($reserva2->id, $ultimosPartidosJugados->get(1)->reserva->id);
		$this->assertEquals($reserva3->id, $ultimosPartidosJugados->get(2)->reserva->id);
		$this->assertEquals($reserva4->id, $ultimosPartidosJugados->get(3)->reserva->id);
		$this->assertEquals($reserva5->id, $ultimosPartidosJugados->get(4)->reserva->id);
	}

	/**
	 * Test que comprueba la función formaUltimosPartidos
	 */
	public function test_forma_ultimos_partidos()
	{
		$user = User::factory()->create();

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDays(1)->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '09:00',
			'hora_cierre' => '22:00',
		]);

		$reserva1 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(1),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva2 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(2),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva3 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva4 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(4),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva5 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(5),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'dobles',
			'cancelada' => false,
		]);

		$reserva6 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(6),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva7 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(7),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => true,
		]);

		//Sets Reserva 1
		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 3,
			'resultado_local' => 3,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 2
		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 7,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 3,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 3
		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 2,
			'resultado_local' => 4,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 3,
			'resultado_local' => 0,
			'resultado_visitante' => 0,
		]);

		//Sets Reserva 5

		Set::factory()->create([
			'reserva_id' => $reserva5->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 7,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva5->id,
			'set_numero' => 2,
			'resultado_local' => 4,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 6

		Set::factory()->create([
			'reserva_id' => $reserva6->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 2,
		]);

		//Sets Reserva 7

		Set::factory()->create([
			'reserva_id' => $reserva7->id,
			'set_numero' => 1,
			'resultado_local' => 1,
			'resultado_visitante' => 0,
		]);
		
		$jugador1 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		$jugador2 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva2->id,
			'es_local' => true,
		]);


		$jugador3 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva3->id,
			'es_local' => true,
		]);

		$jugador4 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva4->id,
			'es_local' => true,
		]);

		$jugador5 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva5->id,
			'es_local' => false,
		]);

		$jugador6 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva6->id,
			'es_local' => true,
		]);

		$jugador7 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva7->id,
			'es_local' => true,
		]);

		$formaUltimosPartidos = $user->formaUltimosPartidos();

		$this->assertEquals(4, count($formaUltimosPartidos));
		$this->assertEquals('V', $formaUltimosPartidos[0]);
		$this->assertEquals('D', $formaUltimosPartidos[1]);
		$this->assertEquals('E', $formaUltimosPartidos[2]);
		$this->assertEquals('V', $formaUltimosPartidos[4]);
		$this->assertArrayNotHasKey(3, $formaUltimosPartidos);
		$this->assertArrayNotHasKey(5, $formaUltimosPartidos);
		$this->assertArrayNotHasKey(6, $formaUltimosPartidos);
	}

	/**
	 * Test que comprueba la función rankingMasPartidosGanados
	 */
	public function test_ranking_mas_partidos_ganados()
	{
		$user = User::factory()->create();
		$user2 = User::factory()->create();
		$user3 = User::factory()->create();

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDays(1)->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '09:00',
			'hora_cierre' => '22:00',
		]);

		$reserva1 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(1),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva2 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(2),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva3 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva4 = Reserva::factory()->create([
			'user_id' => $user2->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(4),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva5 = Reserva::factory()->create([
			'user_id' => $user2->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(5),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva6 = Reserva::factory()->create([
			'user_id' => $user3->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(6),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);


		//Sets Reserva 1
		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 3,
			'resultado_local' => 3,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 2
		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 7,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 3,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 3
		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 2,
			'resultado_local' => 4,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 3,
			'resultado_local' => 1,
			'resultado_visitante' => 0,
		]);

		//Set Reserva 4
		Set::factory()->create([
			'reserva_id' => $reserva4->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 5,
		]);

		//Set Reserva 5
		Set::factory()->create([
			'reserva_id' => $reserva5->id,
			'set_numero' => 1,
			'resultado_local' => 4,
			'resultado_visitante' => 6,
		]);

		//Set Reserva 6
		Set::factory()->create([
			'reserva_id' => $reserva6->id,
			'set_numero' => 1,
			'resultado_local' => 3,
			'resultado_visitante' => 3,
		]);

		
		$jugador1 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		$jugador2 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva2->id,
			'es_local' => true,
		]);


		$jugador3 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva3->id,
			'es_local' => true,
		]);

		$jugador4 = Jugador::factory()->create([
			'user_id' => $user2->id,
			'reserva_id' => $reserva4->id,
			'es_local' => true,
		]);

		$jugador5 = Jugador::factory()->create([
			'user_id' => $user2->id,
			'reserva_id' => $reserva5->id,
			'es_local' => true,
		]);

		$jugador6 = Jugador::factory()->create([
			'user_id' => $user3->id,
			'reserva_id' => $reserva6->id,
			'es_local' => true,
		]);
		
		$ranking = $user->rankingMasPartidosGanados();

		$this->assertEquals(3, $ranking->count());
		$this->assertEquals($user->id, $ranking->first()['usuario']->id);
		$this->assertEquals(2, $ranking->first()['partidos_ganados']);
		$this->assertEquals($user2->id, $ranking->get(1)['usuario']->id);
		$this->assertEquals(1, $ranking->get(1)['partidos_ganados']);
		$this->assertEquals($user3->id, $ranking->get(2)['usuario']->id);
		$this->assertEquals(0, $ranking->get(2)['partidos_ganados']);
	}

	/**
	 * Test que comprueba la función rankingMasSetsGanados
	 */

	public function test_ranking_mas_sets_ganados()
	{
		$user = User::factory()->create();
		$user2 = User::factory()->create();
		$user3 = User::factory()->create();

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDays(1)->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '09:00',
			'hora_cierre' => '22:00',
		]);

		$reserva1 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(1),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva2 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(2),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva3 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva4 = Reserva::factory()->create([
			'user_id' => $user2->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(4),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva5 = Reserva::factory()->create([
			'user_id' => $user2->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(5),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva6 = Reserva::factory()->create([
			'user_id' => $user3->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(6),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);


		//Sets Reserva 1
		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 3,
			'resultado_local' => 3,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 2
		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 7,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 3,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 3
		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 2,
			'resultado_local' => 4,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 3,
			'resultado_local' => 1,
			'resultado_visitante' => 0,
		]);

		//Set Reserva 4
		Set::factory()->create([
			'reserva_id' => $reserva4->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 5,
		]);

		//Set Reserva 5
		Set::factory()->create([
			'reserva_id' => $reserva5->id,
			'set_numero' => 1,
			'resultado_local' => 4,
			'resultado_visitante' => 6,
		]);

		//Set Reserva 6
		Set::factory()->create([
			'reserva_id' => $reserva6->id,
			'set_numero' => 1,
			'resultado_local' => 3,
			'resultado_visitante' => 3,
		]);

		
		$jugador1 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		$jugador2 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva2->id,
			'es_local' => true,
		]);


		$jugador3 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva3->id,
			'es_local' => true,
		]);

		$jugador4 = Jugador::factory()->create([
			'user_id' => $user2->id,
			'reserva_id' => $reserva4->id,
			'es_local' => true,
		]);

		$jugador5 = Jugador::factory()->create([
			'user_id' => $user2->id,
			'reserva_id' => $reserva5->id,
			'es_local' => true,
		]);

		$jugador6 = Jugador::factory()->create([
			'user_id' => $user3->id,
			'reserva_id' => $reserva6->id,
			'es_local' => true,
		]);

		$ranking = $user->rankingMasSetsGanados();

		$this->assertEquals(3, $ranking->count());
		$this->assertEquals($user->id, $ranking->first()['usuario']->id);
		$this->assertEquals(3, $ranking->first()['sets_ganados']);
		$this->assertEquals($user2->id, $ranking->get(1)['usuario']->id);
		$this->assertEquals(1, $ranking->get(1)['sets_ganados']);
		$this->assertEquals($user3->id, $ranking->get(2)['usuario']->id);
		$this->assertEquals(0, $ranking->get(2)['sets_ganados']);
	}

	/**
	 * Test que comprueba la función rankingMayorPorcentajeVictorias
	 */
	public function test_ranking_mayor_porcentaje_victorias()
	{
		$user = User::factory()->create();
		$user2 = User::factory()->create();
		$user3 = User::factory()->create();

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDays(1)->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '09:00',
			'hora_cierre' => '22:00',
		]);

		$reserva1 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(1),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva2 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(2),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva3 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva4 = Reserva::factory()->create([
			'user_id' => $user2->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(4),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva5 = Reserva::factory()->create([
			'user_id' => $user2->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(5),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva6 = Reserva::factory()->create([
			'user_id' => $user3->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(6),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);


		//Sets Reserva 1
		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 3,
			'resultado_local' => 3,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 2
		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 7,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 3,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 3
		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 2,
			'resultado_local' => 4,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 3,
			'resultado_local' => 1,
			'resultado_visitante' => 0,
		]);

		//Set Reserva 4
		Set::factory()->create([
			'reserva_id' => $reserva4->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 5,
		]);

		//Set Reserva 5
		Set::factory()->create([
			'reserva_id' => $reserva5->id,
			'set_numero' => 1,
			'resultado_local' => 4,
			'resultado_visitante' => 6,
		]);

		//Set Reserva 6
		Set::factory()->create([
			'reserva_id' => $reserva6->id,
			'set_numero' => 1,
			'resultado_local' => 3,
			'resultado_visitante' => 3,
		]);

		
		$jugador1 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		$jugador2 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva2->id,
			'es_local' => true,
		]);


		$jugador3 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva3->id,
			'es_local' => true,
		]);

		$jugador4 = Jugador::factory()->create([
			'user_id' => $user2->id,
			'reserva_id' => $reserva4->id,
			'es_local' => true,
		]);

		$jugador5 = Jugador::factory()->create([
			'user_id' => $user2->id,
			'reserva_id' => $reserva5->id,
			'es_local' => true,
		]);

		$jugador6 = Jugador::factory()->create([
			'user_id' => $user3->id,
			'reserva_id' => $reserva6->id,
			'es_local' => true,
		]);

		$ranking = $user->rankingMayorPorcentajeVictorias();

		$this->assertEquals(3, $ranking->count());
		$this->assertEquals($user->id, $ranking->first()['usuario']->id);
		$this->assertEquals(66.66666666666666, $ranking->first()['porcentaje_victorias']);
		$this->assertEquals($user2->id, $ranking->get(1)['usuario']->id);
		$this->assertEquals(50, $ranking->get(1)['porcentaje_victorias']);
		$this->assertEquals($user3->id, $ranking->get(2)['usuario']->id);
		$this->assertEquals(0, $ranking->get(2)['porcentaje_victorias']);
	}

	/**
	 * Test que comprueba la función rankingMasPartidosJugados
	 */
	public function test_ranking_mas_partidos_jugados()
	{
		$user = User::factory()->create();
		$user2 = User::factory()->create();
		$user3 = User::factory()->create();

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDays(1)->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '09:00',
			'hora_cierre' => '22:00',
		]);

		$reserva1 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(1),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva2 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(2),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva3 = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(3),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva4 = Reserva::factory()->create([
			'user_id' => $user2->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(4),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva5 = Reserva::factory()->create([
			'user_id' => $user2->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(5),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);

		$reserva6 = Reserva::factory()->create([
			'user_id' => $user3->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(6),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'tipo_partido' => 'individual',
			'cancelada' => false,
		]);


		//Sets Reserva 1
		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva1->id,
			'set_numero' => 3,
			'resultado_local' => 3,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 2
		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 2,
			'resultado_local' => 6,
			'resultado_visitante' => 7,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva2->id,
			'set_numero' => 3,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		//Sets Reserva 3
		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 6,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 2,
			'resultado_local' => 4,
			'resultado_visitante' => 4,
		]);

		Set::factory()->create([
			'reserva_id' => $reserva3->id,
			'set_numero' => 3,
			'resultado_local' => 1,
			'resultado_visitante' => 0,
		]);

		//Set Reserva 4
		Set::factory()->create([
			'reserva_id' => $reserva4->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 5,
		]);

		//Set Reserva 5
		Set::factory()->create([
			'reserva_id' => $reserva5->id,
			'set_numero' => 1,
			'resultado_local' => 4,
			'resultado_visitante' => 6,
		]);

		//Set Reserva 6
		Set::factory()->create([
			'reserva_id' => $reserva6->id,
			'set_numero' => 1,
			'resultado_local' => 3,
			'resultado_visitante' => 3,
		]);

		
		$jugador1 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva1->id,
			'es_local' => true,
		]);

		$jugador2 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva2->id,
			'es_local' => true,
		]);


		$jugador3 = Jugador::factory()->create([
			'user_id' => $user->id,
			'reserva_id' => $reserva3->id,
			'es_local' => true,
		]);

		$jugador4 = Jugador::factory()->create([
			'user_id' => $user2->id,
			'reserva_id' => $reserva4->id,
			'es_local' => true,
		]);

		$jugador5 = Jugador::factory()->create([
			'user_id' => $user2->id,
			'reserva_id' => $reserva5->id,
			'es_local' => true,
		]);

		$jugador6 = Jugador::factory()->create([
			'user_id' => $user3->id,
			'reserva_id' => $reserva6->id,
			'es_local' => true,
		]);

		$ranking = $user->rankingMasPartidosJugados();

		$this->assertEquals(3, $ranking->count());
		$this->assertEquals($user->id, $ranking->first()['usuario']->id);
		$this->assertEquals(3, $ranking->first()['partidos_jugados']);
		$this->assertEquals($user2->id, $ranking->get(1)['usuario']->id);
		$this->assertEquals(2, $ranking->get(1)['partidos_jugados']);
		$this->assertEquals($user3->id, $ranking->get(2)['usuario']->id);
		$this->assertEquals(1, $ranking->get(2)['partidos_jugados']);
	}

}
