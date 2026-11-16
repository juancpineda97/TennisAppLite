<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\Pista;
use App\Models\Reserva;
use App\Models\User;
use Carbon\Carbon;
use App\Models\PistaCierre;
use App\Models\PistaHorario;


class PistaTest extends TestCase
{
    use RefreshDatabase, WithFaker;

	/**
	 * Test de la función getReservasDeHoy
	 */
	public function test_get_reservas_de_hoy()
    {
        $pista = Pista::factory()->create();
        $user = User::factory()->create();

        $hoy = Carbon::today();
        $reserva1 = Reserva::factory()->create([
            'pista_id' => $pista->id,
            'user_id' => $user->id,
            'fecha_reserva' => $hoy->toDateString(),
        ]);

		$ayer = clone $hoy;
		$ayer->subDays(1);
		
		$reserva2 = Reserva::factory()->create([
            'pista_id' => $pista->id,
            'user_id' => $user->id,
            'fecha_reserva' => $ayer->toDateString(),
        ]);

        $reservasHoy = $pista->getReservasDeHoy();

        $this->assertCount(1, $reservasHoy);
		$this->assertEquals($hoy->toDateString(), $reservasHoy->first()->fecha_reserva);
		$this->assertEquals($user->id, $reservasHoy->first()->user_id);
		$this->assertEquals($reserva1->id, $reservasHoy->first()->id);
		$this->assertNotEquals($reserva2->id, $reservasHoy->first()->id);
        $this->assertNotEquals($ayer->toDateString(), $reservasHoy->first()->fecha_reserva);
    }

	/**
	 * Test de la función getReservasAnteriores
	 */
	public function test_get_reservas_anteriores()
	{
		$pista = Pista::factory()->create();
		$user = User::factory()->create();

		$hoy = Carbon::today();
		$ayer = clone $hoy;
		$ayer->subDays(1);
		$anteayer = clone $ayer;
		$anteayer->subDays(1);

		Reserva::factory()->create([
			'pista_id' => $pista->id,
			'user_id' => $user->id,
			'fecha_reserva' => $ayer->toDateString(),
		]);

		Reserva::factory()->create([
			'pista_id' => $pista->id,
			'user_id' => $user->id,
			'fecha_reserva' => $anteayer->toDateString(),
		]);

		Reserva::factory()->create([
			'pista_id' => $pista->id,
			'user_id' => $user->id,
			'fecha_reserva' => $hoy->toDateString(),
		]);

		$reservasAnteriores = $pista->getReservasAnteriores();

		$this->assertCount(2, $reservasAnteriores);
		$this->assertEquals($ayer->toDateString(), $reservasAnteriores->first()->fecha_reserva);
		$this->assertEquals($anteayer->toDateString(), $reservasAnteriores->last()->fecha_reserva);
	}
	
	/**
	 * Test de la función getReservasFuturas
	 */
	public function test_get_reservas_futuras()
	{
		$pista = Pista::factory()->create();
		$user = User::factory()->create();

		$hoy = Carbon::today();
		$manana = clone $hoy;
		$manana->addDays(1);
		$pasado = clone $manana;
		$pasado->addDays(1);

		Reserva::factory()->create([
			'pista_id' => $pista->id,
			'user_id' => $user->id,
			'fecha_reserva' => $manana->toDateString(),
		]);

		Reserva::factory()->create([
			'pista_id' => $pista->id,
			'user_id' => $user->id,
			'fecha_reserva' => $pasado->toDateString(),
		]);

		Reserva::factory()->create([
			'pista_id' => $pista->id,
			'user_id' => $user->id,
			'fecha_reserva' => $hoy->toDateString(),
		]);

		$reservasFuturas = $pista->getReservasFuturas();

		$this->assertCount(2, $reservasFuturas);
		$this->assertEquals($manana->toDateString(), $reservasFuturas->first()->fecha_reserva);
		$this->assertEquals($pasado->toDateString(), $reservasFuturas->last()->fecha_reserva);
	}
	
	/*
	 * Test de la función getDisponibilidades con pista libre
	 */
	public function test_get_disponibilidades_pista_libre()
	{	
		$pista1 = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$pista2 = Pista::factory()->create([
			'duracion_reserva' => 45,
		]);

		$pista3 = Pista::factory()->create([
			'duracion_reserva' => 120,
		]);

		$pista4 = Pista::factory()->create([
			'duracion_reserva' => 59,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista1->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '08:00',
			'hora_cierre' => '18:00',
		]);

		PistaHorario::factory()->create([
			'pista_id' => $pista2->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '08:30',
			'hora_cierre' => '10:00',
		]);

		PistaHorario::factory()->create([
			'pista_id' => $pista3->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '14:45',
			'hora_cierre' => '16:45',
		]);

		PistaHorario::factory()->create([
			'pista_id' => $pista4->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '15:00',
			'hora_cierre' => '16:00',
		]);

		$fecha = now()->addDay()->format('Y-m-d');

        $disponibilidades1 = $pista1->getDisponibilidades($fecha);
		$disponibilidades2 = $pista2->getDisponibilidades($fecha);
		$disponibilidades3 = $pista3->getDisponibilidades($fecha);
		$disponibilidades4 = $pista4->getDisponibilidades($fecha);

        $this->assertTrue($disponibilidades1['hayReservasDisponibles']);
		$this->assertTrue($disponibilidades2['hayReservasDisponibles']);
		$this->assertTrue($disponibilidades3['hayReservasDisponibles']);
		$this->assertTrue($disponibilidades4['hayReservasDisponibles']);

        $this->assertNotEmpty($disponibilidades1['horarios']);
		$this->assertNotEmpty($disponibilidades2['horarios']);
		$this->assertNotEmpty($disponibilidades3['horarios']);
		$this->assertNotEmpty($disponibilidades4['horarios']);

		$this->assertCount(10, $disponibilidades1['horarios']);
		$this->assertCount(2, $disponibilidades2['horarios']);
		$this->assertCount(1, $disponibilidades3['horarios']);
		$this->assertCount(1, $disponibilidades4['horarios']);

        $this->assertEquals('08:00', $disponibilidades1['horarios'][0]['hora_inicio']);
        $this->assertEquals('09:00', $disponibilidades1['horarios'][0]['hora_fin']);
        $this->assertFalse($disponibilidades1['horarios'][0]['reservada']);
		$this->assertEquals('17:00', $disponibilidades1['horarios'][9]['hora_inicio']);
		$this->assertEquals('18:00', $disponibilidades1['horarios'][9]['hora_fin']);
		$this->assertFalse($disponibilidades1['horarios'][9]['reservada']);

		$this->assertEquals('08:30', $disponibilidades2['horarios'][0]['hora_inicio']);
        $this->assertEquals('09:15', $disponibilidades2['horarios'][0]['hora_fin']);
        $this->assertFalse($disponibilidades2['horarios'][0]['reservada']);
		$this->assertEquals('09:15', $disponibilidades2['horarios'][1]['hora_inicio']);
		$this->assertEquals('10:00', $disponibilidades2['horarios'][1]['hora_fin']);
		$this->assertFalse($disponibilidades2['horarios'][1]['reservada']);

		$this->assertEquals('14:45', $disponibilidades3['horarios'][0]['hora_inicio']);
        $this->assertEquals('16:45', $disponibilidades3['horarios'][0]['hora_fin']);
        $this->assertFalse($disponibilidades3['horarios'][0]['reservada']);

		$this->assertEquals('15:00', $disponibilidades4['horarios'][0]['hora_inicio']);
        $this->assertEquals('15:59', $disponibilidades4['horarios'][0]['hora_fin']);
        $this->assertFalse($disponibilidades4['horarios'][0]['reservada']);
	}

	/*
	 * Test de la función getDisponibilidades con pista ocupada
	 */
	public function test_get_disponibilidades_pista_ocupada()
	{
		$pista1 = Pista::factory()->create([
			'duracion_reserva' => 60,
        ]);

		$pista2 = Pista::factory()->create([
			'duracion_reserva' => 45,
        ]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista1->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '08:00',
			'hora_cierre' => '18:00',
		]);

		PistaHorario::factory()->create([
			'pista_id' => $pista2->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '08:30',
			'hora_cierre' => '10:00',
		]);

		$fecha = now()->addDay()->format('Y-m-d');
		
		Reserva::factory()->create([
			'pista_id' => $pista1->id,
			'fecha_reserva' => $fecha,
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
		]);

		Reserva::factory()->create([
			'pista_id' => $pista1->id,
			'fecha_reserva' => $fecha,
			'hora_inicio' => '12:00',
			'hora_fin' => '13:00',
			'cancelada' => false,
		]);

		Reserva::factory()->create([
			'pista_id' => $pista1->id,
			'fecha_reserva' => $fecha,
			'hora_inicio' => '16:00',
			'hora_fin' => '17:00',
			'cancelada' => true,
		]);

		Reserva::factory()->create([
			'pista_id' => $pista1->id,
			'fecha_reserva' => $fecha,
			'hora_inicio' => '17:00',
			'hora_fin' => '18:00',
			'cancelada' => false,
		]);

		Reserva::factory()->create([
			'pista_id' => $pista2->id,
			'fecha_reserva' => $fecha,
			'hora_inicio' => '09:15',
			'hora_fin' => '10:00',
			'cancelada' => false,
		]);

		$disponibilidades1 = $pista1->getDisponibilidades($fecha);
		$disponibilidades2 = $pista2->getDisponibilidades($fecha);

		$this->assertTrue($disponibilidades1['hayReservasDisponibles']);
		$this->assertTrue($disponibilidades2['hayReservasDisponibles']);

		$this->assertNotEmpty($disponibilidades1['horarios']);
		$this->assertNotEmpty($disponibilidades2['horarios']);

		$this->assertTrue($disponibilidades1['horarios'][0]['reservada']);
		$this->assertEquals('08:00', $disponibilidades1['horarios'][0]['hora_inicio']);
		$this->assertEquals('09:00', $disponibilidades1['horarios'][0]['hora_fin']);
		$this->assertFalse($disponibilidades1['horarios'][1]['reservada']);
		$this->assertEquals('09:00', $disponibilidades1['horarios'][1]['hora_inicio']);
		$this->assertEquals('10:00', $disponibilidades1['horarios'][1]['hora_fin']);
		$this->assertTrue($disponibilidades1['horarios'][4]['reservada']);
		$this->assertEquals('12:00', $disponibilidades1['horarios'][4]['hora_inicio']);
		$this->assertEquals('13:00', $disponibilidades1['horarios'][4]['hora_fin']);
		$this->assertFalse($disponibilidades1['horarios'][8]['reservada']);
		$this->assertEquals('16:00', $disponibilidades1['horarios'][8]['hora_inicio']);
		$this->assertEquals('17:00', $disponibilidades1['horarios'][8]['hora_fin']);
		$this->assertTrue($disponibilidades1['horarios'][9]['reservada']);
		$this->assertEquals('17:00', $disponibilidades1['horarios'][9]['hora_inicio']);
		$this->assertEquals('18:00', $disponibilidades1['horarios'][9]['hora_fin']);
		$this->assertCount(10, $disponibilidades1['horarios']);

		$this->assertFalse($disponibilidades2['horarios'][0]['reservada']);
		$this->assertEquals('08:30', $disponibilidades2['horarios'][0]['hora_inicio']);
		$this->assertEquals('09:15', $disponibilidades2['horarios'][0]['hora_fin']);
		$this->assertTrue($disponibilidades2['horarios'][1]['reservada']);
		$this->assertEquals('09:15', $disponibilidades2['horarios'][1]['hora_inicio']);
		$this->assertEquals('10:00', $disponibilidades2['horarios'][1]['hora_fin']);
		$this->assertCount(2, $disponibilidades2['horarios']);
	}

	/*
	 * Test de la función getDisponibilidades con pista ocupada todo el día
	 */
	public function test_get_disponibilidades_pista_ocupada_todo_el_dia()
	{
		$pista1 = Pista::factory()->create([
			'duracion_reserva' => 45,
        ]);

		$pista2 = Pista::factory()->create([
			'duracion_reserva' => 120,
        ]);

		$pista3 = Pista::factory()->create([
			'duracion_reserva' => 59,
        ]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista1->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '08:30',
			'hora_cierre' => '10:00',
		]);

		PistaHorario::factory()->create([
			'pista_id' => $pista2->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '14:45',
			'hora_cierre' => '16:45',
		]);

		PistaHorario::factory()->create([
			'pista_id' => $pista3->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '15:00',
			'hora_cierre' => '16:00',
		]);

		$fecha = now()->addDay()->format('Y-m-d');
		
		Reserva::factory()->create([
			'pista_id' => $pista1->id,
			'fecha_reserva' => $fecha,
			'hora_inicio' => '08:30',
			'hora_fin' => '09:15',
			'cancelada' => false,
		]);

		Reserva::factory()->create([
			'pista_id' => $pista1->id,
			'fecha_reserva' => $fecha,
			'hora_inicio' => '09:15',
			'hora_fin' => '10:00',
			'cancelada' => false,
		]);

		Reserva::factory()->create([
			'pista_id' => $pista2->id,
			'fecha_reserva' => $fecha,
			'hora_inicio' => '14:45',
			'hora_fin' => '16:45',
			'cancelada' => false,
		]);

		Reserva::factory()->create([
			'pista_id' => $pista3->id,
			'fecha_reserva' => $fecha,
			'hora_inicio' => '15:00',
			'hora_fin' => '15:59',
			'cancelada' => false,
		]);


		$disponibilidades1 = $pista1->getDisponibilidades($fecha);
		$disponibilidades2 = $pista2->getDisponibilidades($fecha);
		$disponibilidades3 = $pista3->getDisponibilidades($fecha);

		$this->assertFalse($disponibilidades1['hayReservasDisponibles']);
		$this->assertFalse($disponibilidades2['hayReservasDisponibles']);
		$this->assertFalse($disponibilidades3['hayReservasDisponibles']);

		$this->assertNotEmpty($disponibilidades1['horarios']);
		$this->assertNotEmpty($disponibilidades2['horarios']);
		$this->assertNotEmpty($disponibilidades3['horarios']);

		$this->assertTrue($disponibilidades1['horarios'][0]['reservada']);
		$this->assertEquals('08:30', $disponibilidades1['horarios'][0]['hora_inicio']);
		$this->assertEquals('09:15', $disponibilidades1['horarios'][0]['hora_fin']);
		$this->assertTrue($disponibilidades1['horarios'][1]['reservada']);
		$this->assertEquals('09:15', $disponibilidades1['horarios'][1]['hora_inicio']);
		$this->assertEquals('10:00', $disponibilidades1['horarios'][1]['hora_fin']);
		$this->assertCount(2, $disponibilidades1['horarios']);

		$this->assertTrue($disponibilidades2['horarios'][0]['reservada']);
		$this->assertEquals('14:45', $disponibilidades2['horarios'][0]['hora_inicio']);
		$this->assertEquals('16:45', $disponibilidades2['horarios'][0]['hora_fin']);
		$this->assertCount(1, $disponibilidades2['horarios']);

		$this->assertTrue($disponibilidades3['horarios'][0]['reservada']);
		$this->assertEquals('15:00', $disponibilidades3['horarios'][0]['hora_inicio']);
		$this->assertEquals('15:59', $disponibilidades3['horarios'][0]['hora_fin']);
		$this->assertCount(1, $disponibilidades3['horarios']);
	}

	/*
	 * Test de la función getDisponibilidades con el día de ayer
	 */
	public function test_get_disponibilidades_dia_ayer()
	{
		$pista = Pista::factory()->create([
			'duracion_reserva' => 180,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '08:00',
			'hora_cierre' => '18:00',
		]);

		$ayer = now()->subDay()->format('Y-m-d');
		$disponibilidades = $pista->getDisponibilidades($ayer);

		$this->assertTrue($disponibilidades['hayReservasDisponibles']);
		$this->assertNotEmpty($disponibilidades['horarios']);
		$this->assertEquals('08:00', $disponibilidades['horarios'][0]['hora_inicio']);
		$this->assertEquals('11:00', $disponibilidades['horarios'][0]['hora_fin']);
		$this->assertFalse($disponibilidades['horarios'][0]['reservada']);
		$this->assertEquals('14:00', $disponibilidades['horarios'][2]['hora_inicio']);
		$this->assertEquals('17:00', $disponibilidades['horarios'][2]['hora_fin']);
		$this->assertFalse($disponibilidades['horarios'][2]['reservada']);
		$this->assertCount(3, $disponibilidades['horarios']);
	}

	/*
	 * Test de la función estaAbierta estando abierta
	 */
	public function test_esta_abierta()
	{
		// Fijar la fecha/hora actual
        Carbon::setTestNow($now = Carbon::parse('2025-05-13 14:30'));

        $pista = Pista::factory()->create();
		$diaSemana = $now->dayOfWeek - 1; // 0=Lun…6=Dom

        PistaHorario::factory()->create([
            'pista_id'      => $pista->id,
            'dia_semana'    => $diaSemana,
            'hora_apertura' => '14:00',
            'hora_cierre'   => '15:00',
        ]);

		$this->assertTrue($pista->estaAbierta());
	}

	/*
	 * Test de la función estaAbierta estando cerrado por horario
	 */
	public function test_esta_cerrada_por_horario()
	{
		// Fijar la fecha/hora actual
		Carbon::setTestNow($now = Carbon::parse('2025-05-13 14:30'));

		$pista = Pista::factory()->create();
		$diaSemana = $now->dayOfWeek - 1; // 0=Lun…6=Dom

		PistaHorario::factory()->create([
			'pista_id'      => $pista->id,
			'dia_semana'    => $diaSemana,
			'hora_apertura' => '15:00',
			'hora_cierre'   => '16:00',
		]);

		$this->assertFalse($pista->estaAbierta());
	}

	/*
	 * Test de la función estaAbierta estando cerrado por cierre
	 */
	public function test_esta_cerrada_por_cierre()
	{
		// Fijar la fecha/hora actual
		Carbon::setTestNow($now = Carbon::parse('2025-05-13 14:30'));

		$pista = Pista::factory()->create();
		$diaSemana = $now->dayOfWeek - 1; // 0=Lun…6=Dom

		PistaCierre::factory()->create([
            'pista_id'     => $pista->id,
            'fecha_cierre' => $now->toDateString(),
        ]);

		$this->assertFalse($pista->estaAbierta());
	}
}