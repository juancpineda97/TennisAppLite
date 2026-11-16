<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Pista;
use App\Models\Reserva;
use App\Models\Set;
use App\Models\Jugador;
use App\Models\PistaHorario;

class RankingsControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Test que comprueba que se puede ver el ranking general de usuarios
     */
    public function test_muestra_ranking_general_usuarios()
    {
		/** @var \App\Models\User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

		$user2 = User::factory()->create();
		$user3 = User::factory()->create();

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


        $response = $this->get(route('ranking.index'));


        $response->assertStatus(200)->assertViewIs('rankings.index')
            ->assertSee($user->name)
            ->assertSee($user2->name)
            ->assertSee($user3->name)
			->assertSessionHasNoErrors();
    }

    /**
     * Test que comprueba que no se puede ver el ranking general de usuarios si no se está autenticado
     */
    public function test_no_puede_ver_ranking_general_usuarios_si_no_esta_autenticado()
    {
        $response = $this->get(route('ranking.index'));

        $response->assertStatus(302)->assertSessionHasNoErrors();

        $response->assertRedirect(route('login'));
    }

    /**
     * Test que comprueba que se puede ver el ranking individual de más partidos ganados
     */
    public function test_muestra_ranking_partidos_ganados()
    {
		/** @var \App\Models\User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

		$user2 = User::factory()->create();
		$user3 = User::factory()->create();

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

        $response = $this->get(route('ranking.partidosGanados'));

        $response->assertStatus(200)->assertViewIs('rankings.ranking')
            ->assertSee($user->name)
            ->assertSee($user2->name)
            ->assertSee($user3->name)
			->assertSessionHasNoErrors();
    }

    /**
     * Test que comprueba que no se puede ver el ranking individual de más partidos ganados si no se está autenticado
     */
    public function test_no_puede_ver_ranking_partidos_ganados_si_no_esta_autenticado()
    {
        $response = $this->get(route('ranking.partidosGanados'));

        $response->assertStatus(302)->assertSessionHasNoErrors();
        $response->assertRedirect(route('login'));
    }

    /**
     * Test que comprueba que se puede ver el ranking individual de más sets ganados
     */
    public function test_muestra_ranking_sets_ganados()
    {
		/** @var \App\Models\User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

		$user2 = User::factory()->create();
		$user3 = User::factory()->create();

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

        $response = $this->get(route('ranking.setsGanados'));

        $response->assertStatus(200)->assertViewIs('rankings.ranking')
            ->assertSee($user->name)
            ->assertSee($user2->name)
            ->assertSee($user3->name)
			->assertSessionHasNoErrors();
    }

    /**
     * Test que comprueba que no se puede ver el ranking individual de más sets ganados si no se está autenticado
     */
    public function test_no_puede_ver_ranking_sets_ganados_si_no_esta_autenticado()
    {
        $response = $this->get(route('ranking.setsGanados'));

        $response->assertStatus(302)->assertSessionHasNoErrors();
        $response->assertRedirect(route('login'));
    }

    /**
     * Test que comprueba que se puede ver el ranking individual de más partidos jugados
     */
    public function test_muestra_ranking_partidos_jugados()
    {
		/** @var \App\Models\User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

		$user2 = User::factory()->create();
		$user3 = User::factory()->create();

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

        $response = $this->get(route('ranking.partidosJugados'));

        $response->assertStatus(200)->assertViewIs('rankings.ranking')
            ->assertSee($user->name)
            ->assertSee($user2->name)
            ->assertSee($user3->name)
			->assertSessionHasNoErrors();
    }

    /**
     * Test que comprueba que no se puede ver el ranking individual de más partidos jugados si no se está autenticado
     */
    public function test_no_puede_ver_ranking_partidos_jugados_si_no_esta_autenticado()
    {
        $response = $this->get(route('ranking.partidosJugados'));

        $response->assertStatus(302)->assertSessionHasNoErrors();
        $response->assertRedirect(route('login'));
    }

    /**
     * Test que comprueba que se puede ver el ranking individual de mayor porcentaje de victorias
     */
    public function test_muestra_ranking_porcentaje_victorias()
    {
		/** @var \App\Models\User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

		$user2 = User::factory()->create();
		$user3 = User::factory()->create();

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

        $response = $this->get(route('ranking.porcentajeVictorias'));

        $response->assertStatus(200)->assertViewIs('rankings.ranking')
            ->assertSee($user->name)
            ->assertSee($user2->name)
            ->assertSee($user3->name)
			->assertSessionHasNoErrors();
    }

    /**
     * Test que comprueba que no se puede ver el ranking individual de mayor porcentaje de victorias si no se está autenticado
     */
    public function test_no_puede_ver_ranking_porcentaje_victorias_si_no_esta_autenticado()
    {
        $response = $this->get(route('ranking.porcentajeVictorias'));

        $response->assertStatus(302)->assertSessionHasNoErrors();
        $response->assertRedirect(route('login'));
    }
}
