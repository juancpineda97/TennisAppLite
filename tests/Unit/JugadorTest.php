<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\Jugador;
use App\Models\Reserva;
use App\Models\User;
use App\Models\Pista;
use App\Models\Set;
use App\Models\PistaHorario;

class JugadorTest extends TestCase
{
    use RefreshDatabase, WithFaker;

	/**
	 * Test que comprueba la función esGanador
	 */
	public function test_esGanador()
	{
		$user = User::factory()->create();

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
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

		$this->assertEquals('ganador', $jugador1->esGanador());
		$this->assertEquals('perdedor', $jugador2->esGanador());
		$this->assertEquals('empate', $jugador3->esGanador());
		$this->assertNull($jugador4->esGanador());
	}
}
