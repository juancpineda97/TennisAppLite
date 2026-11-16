<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\Reserva;
use App\Models\Pista;
use App\Models\PistaHorario;
use App\Models\Set;

class ReservaTest extends TestCase
{
	use RefreshDatabase, WithFaker;

	/**
	 * Test que comprueba la función calcularGanador
	 */
	public function test_calcular_ganador()
	{
		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana = (now()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana,
			'hora_apertura' => '08:00',
			'hora_cierre' => '15:00',
		]);

		$reserva1 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now(),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
		]);

		$reserva2 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now(),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'cancelada' => false,
		]);

		$reserva3 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now(),
			'hora_inicio' => '12:00',
			'hora_fin' => '13:00',
			'cancelada' => false,
		]);

		$sets1 = [
			['resultado_local' => 6, 'resultado_visitante' => 4],
			['resultado_local' => 2, 'resultado_visitante' => 6],
			['resultado_local' => 6, 'resultado_visitante' => 6],
			['resultado_local' => 7, 'resultado_visitante' => 5],
			['resultado_local' => 6, 'resultado_visitante' => 3],
		];

		$sets2 = [
			['resultado_local' => 1, 'resultado_visitante' => 6],
			['resultado_local' => 2, 'resultado_visitante' => 6],
			['resultado_local' => 6, 'resultado_visitante' => 6],
			['resultado_local' => 7, 'resultado_visitante' => 5],
		];

		$sets3 = [
			['resultado_local' => 6, 'resultado_visitante' => 4],
			['resultado_local' => 2, 'resultado_visitante' => 6],
			['resultado_local' => 6, 'resultado_visitante' => 6]
		];

		foreach ($sets1 as $set) {
			Set::factory()->create([
				'reserva_id' => $reserva1->id,
				'resultado_local' => $set['resultado_local'],
				'resultado_visitante' => $set['resultado_visitante'],
			]);
		}

		foreach ($sets2 as $set) {
			Set::factory()->create([
				'reserva_id' => $reserva2->id,
				'resultado_local' => $set['resultado_local'],
				'resultado_visitante' => $set['resultado_visitante'],
			]);
		}

		foreach ($sets3 as $set) {
			Set::factory()->create([
				'reserva_id' => $reserva3->id,
				'resultado_local' => $set['resultado_local'],
				'resultado_visitante' => $set['resultado_visitante'],
			]);
		}

		$this->assertEquals('local', $reserva1->calcularGanador());
		$this->assertEquals('visitante', $reserva2->calcularGanador());
		$this->assertEquals('empate', $reserva3->calcularGanador());
	}

	/**
	 * Test que comprueba la función calcularGanador con una reserva sin sets
	 */
	public function test_calcular_ganador_sin_sets()
	{
		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana = (now()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana,
			'hora_apertura' => '08:00',
			'hora_cierre' => '15:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now(),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
		]);

		$this->assertNull($reserva->calcularGanador());
	}

	/**
	 * Test que comprueba la función getEstadoAttribute
	 */
	public function test_get_estado_attribute()
	{
		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '08:00',
			'hora_cierre' => '15:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDay(),
			'hora_inicio' => '08:00:00',
			'hora_fin' => '09:00:00',
			'cancelada' => false,
		]);

		$this->assertEquals('Pendiente', $reserva->estado);

		$reserva->cancelada = true;
		$reserva->save();

		$this->assertEquals('Cancelada', $reserva->estado);

		$reserva->hora_inicio = now()->subHour()->format('H:i:s');
		$reserva->hora_fin = '23:59:59';
		$reserva->fecha_reserva = now();
		$reserva->cancelada = true;
		$reserva->save();

		$this->assertEquals('Cancelada', $reserva->estado);

		$reserva->cancelada = false;

		$this->assertEquals('En juego', $reserva->estado);

		$reserva->fecha_reserva = now()->subDay();
		$reserva->save();

		$this->assertEquals('Jugada', $reserva->estado);
	}
}
