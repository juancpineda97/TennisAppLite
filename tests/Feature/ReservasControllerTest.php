<?php

namespace Tests\Feature;

use App\Models\Jugador;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Reserva;
use App\Models\Pista;
use App\Models\PistaHorario;
use App\Models\Set;
use Carbon\Carbon;
use App\Models\Torneo;
use App\Models\TorneoJugador;
use App\Models\TorneoPartido;

class ReservasControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

	/**
	 * Test que comprueba que se muestran todas las reservas de un usuario
	 */
	public function test_muestra_reservas_usuario_correctamente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
        $this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$reserva1 = Reserva::factory()->create([
			'pista_id' => $pista->id,
		]);

		$reserva2 = Reserva::factory()->create([
			'pista_id' => $pista->id,
		]);

		$response = $this->get(route('reservas.index'));

		$response->assertStatus(200)->assertViewIs('reservas.index')
			->assertSee(Carbon::parse($reserva1->fecha_reserva)->format('d/m/Y'))
			->assertSee(Carbon::parse($reserva1->hora_inicio)->format('H:i'))
			->assertSee(Carbon::parse($reserva1->hora_fin)->format('H:i'))
			->assertSee(Carbon::parse($reserva2->fecha_reserva)->format('d/m/Y'))
			->assertSee(Carbon::parse($reserva2->hora_inicio)->format('H:i'))
			->assertSee(Carbon::parse($reserva2->hora_fin)->format('H:i'))
			->assertSee($pista->nombre)
			->assertSee("Reservar")
			->assertSee("Ver Detalles")
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se muestran las reservas juagadas de un usuario
	 */
	public function test_muestra_reservas_jugadas_usuario_correctamente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$reserva1 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
		]);

		$response = $this->get(route('reservas.index'));

		$response->assertStatus(200)->assertViewIs('reservas.index')
			->assertSee(Carbon::parse($reserva1->hora_inicio)->format('H:i'))
			->assertSee(Carbon::parse($reserva1->hora_fin)->format('H:i'))
			->assertSee(Carbon::parse($reserva1->fecha_reserva)->format('d/m/Y'))
			->assertSee($pista->nombre)
			->assertSee("Jugada")
			->assertSee("Ver Detalles")
			->assertDontSee("Cancelar")
			->assertSee("Reservar")
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se muestran las reservas canceladas de un usuario
	 */
	public function test_muestra_reservas_canceladas_usuario_correctamente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$reserva1 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'cancelada' => true,
		]);

		$response = $this->get(route('reservas.index'));

		$response->assertStatus(200)->assertViewIs('reservas.index')
			->assertSee(Carbon::parse($reserva1->fecha_reserva)->format('d/m/Y'))
			->assertSee(Carbon::parse($reserva1->hora_inicio)->format('H:i'))
			->assertSee(Carbon::parse($reserva1->hora_fin)->format('H:i'))
			->assertSee($pista->nombre)
			->assertSee("Cancelada")
			->assertSee("Ver Detalles")
			->assertDontSee("Cancelar")
			->assertSee("Reservar")
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se muestran las reservas en juego de un usuario
	 */
	public function test_muestra_reservas_en_juego_usuario_correctamente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([]);

		$reserva1 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->format('Y-m-d'),
			'hora_inicio' => '00:00',
			'hora_fin' => '23:59',
			'cancelada' => false,
		]);

		$response = $this->get(route('reservas.index'));

		$response->assertStatus(200)->assertViewIs('reservas.index')
			->assertSee($pista->nombre)
			->assertSee($reserva1->hora_inicio)
			->assertSee($reserva1->hora_fin)
			->assertSee(Carbon::parse($reserva1->fecha_reserva)->format('d/m/Y'))
			->assertSee("En juego")
			->assertSee("Ver Detalles")
			->assertDontSee("Cancelar")
			->assertSee("Reservar")
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se muestran las reservas próximas de un usuario
	 */
	public function test_muestra_reservas_proximas_usuario_correctamente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$reserva1 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDay()->format('Y-m-d'),
		]);

		$response = $this->get(route('reservas.index'));

		$response->assertStatus(200)->assertViewIs('reservas.index')
			->assertSee(Carbon::parse($reserva1->hora_inicio)->format('H:i'))
			->assertSee(Carbon::parse($reserva1->hora_fin)->format('H:i'))
			->assertSee(Carbon::parse($reserva1->fecha_reserva)->format('d/m/Y'))
			->assertSee($pista->nombre)
			->assertSee("Pendiente")
			->assertSee("Ver Detalles")
			->assertSee("Cancelar")
			->assertSee("Reservar")
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se muestra el boton de ver torneo en la lista de reservas
	 */
	public function test_muestra_boton_ver_torneo_en_lista_reservas()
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

		$reserva = Reserva::factory()->create([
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

		TorneoPartido::factory()->create([
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva->id,
			'participante_a_id' => $jugador_torneo_1->id,
			'participante_b_id' => $jugador_torneo_2->id,
		]);

		$response = $this->get(route('reservas.index'));

		$response->assertStatus(200)->assertViewIs('reservas.index')
			->assertSee(Carbon::parse($reserva->hora_inicio)->format('H:i'))
			->assertSee(Carbon::parse($reserva->hora_fin)->format('H:i'))
			->assertSee(Carbon::parse($reserva->fecha_reserva)->format('d/m/Y'))
			->assertSee($pista->nombre)
			->assertSee("Pendiente")
			->assertSee("Ver Detalles")
			->assertSee("Cancelar")
			->assertSee("Reservar")
			->assertSee("Ver Torneo")
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se muestra Por determinar en el tipo de partido si no se ha especificado
	 */
	public function test_muestra_por_determinar_tipo_partido()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$reserva1 = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'tipo_partido' => null,
		]);

		$response = $this->get(route('reservas.index'));

		$response->assertStatus(200)->assertViewIs('reservas.index')
			->assertSee(Carbon::parse($reserva1->hora_inicio)->format('H:i'))
			->assertSee(Carbon::parse($reserva1->hora_fin)->format('H:i'))
			->assertSee(Carbon::parse($reserva1->fecha_reserva)->format('d/m/Y'))
			->assertSee($pista->nombre)
			->assertSee("Por determinar")
			->assertSee("Ver Detalles")
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que no se muestran las reservas de un usuario que no ha hecho ninguna
	 */
	public function test_no_muestra_reservas_usuario_sin_reservas()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
        $this->actingAs($user);

		$response = $this->get(route('reservas.index'));

		$response->assertStatus(200)->assertViewIs('reservas.index')
			->assertSee("No tienes reservas.")
			->assertSee("Reservar")
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que no se muestran reservas a un usuario no autenticado
	 */
	public function test_no_muestra_reservas_usuario_no_autenticado()
	{
		$response = $this->get(route('reservas.index'));

		$response->assertStatus(302)->assertRedirect(route('login'))->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se muestra el formulario de búsqueda de reservas
	 */
	public function test_muestra_formulario_busqueda_reservas()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$response = $this->get(route('reservas.search'));

		$response->assertStatus(200)->assertViewIs('reservas.search')
			->assertSee("Buscar")->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que no se muestra el formulario de búsqueda de reservas a un usuario no autenticado
	 */
	public function test_no_muestra_formulario_busqueda_reservas_usuario_no_autenticado()
	{
		$response = $this->get(route('reservas.search'));

		$response->assertStatus(302)->assertRedirect(route('login'))->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se muestran todas las pistas disponibles para una fecha
	 */
	public function test_muestra_pistas_disponibles_para_fecha()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista1 = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);
		$pista2 = Pista::factory()->create([
			'duracion_reserva' => 90,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista1->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '08:00',
			'hora_cierre' => '17:00',
		]);

		PistaHorario::factory()->create([
			'pista_id' => $pista2->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '02:00',
			'hora_cierre' => '08:30',
		]);

		$response = $this->post(route('reservas.search'), [
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
		]);

		$response->assertStatus(200)->assertViewIs('reservas.search')
			->assertSee($pista1->nombre)
			->assertSee($pista2->nombre)
			->assertSee($pista1->coste)
			->assertSee($pista2->coste)
			->assertSee($pista1->tipo)
			->assertSee($pista2->tipo)
			->assertSessionHasNoErrors();
	}

	/*
	 * Test que comprueba que se muestran todas las reservas disponibles para una fecha
	 */
	public function test_muestra_reservas_disponibles_para_fecha()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 90,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '10:00',
			'hora_cierre' => '17:00',
		]);

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '22:00',
			'hora_cierre' => '23:30',
		]);

		Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDay()->format('Y-m-d'),
			'hora_inicio' => '11:30',
            'hora_fin' => '13:00',
		]);

		$response = $this->post(route('reservas.search'), [
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
		]);

		$response->assertStatus(200)->assertViewIs('reservas.search')
			->assertSeeInOrder([
				'10:00 - 11:30',
				'11:30 - 13:00',
				'13:00 - 14:30',
				'14:30 - 16:00',
				'22:00 - 23:30',
			])
			->assertDontSee('07:00 - 08:00')
			->assertDontSee('15:00 - 16:00')
			->assertSeeHtml('<button type="button" class="btn btn-primary" disabled>11:30 - 13:00</button>')
			->assertSee($pista->nombre)
			->assertSessionHasNoErrors();
	}

	/*
	 * Test que comprueba que se muestran todas las reservas disponibles para una fecha 
	 * en la que dos tramos coinciden en un mismo día
	 */
	public function test_muestra_reservas_disponibles_para_fecha_tramos_coincidentes()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 120,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '10:00',
			'hora_cierre' => '17:00',
		]);

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '11:00',
			'hora_cierre' => '20:00',
		]);

		$response = $this->post(route('reservas.search'), [
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
		]);

		$response->assertStatus(200)->assertViewIs('reservas.search')
			->assertSeeInOrder([
				'10:00 - 12:00',
				'12:00 - 14:00',
				'14:00 - 16:00',
				'16:00 - 18:00',
				'18:00 - 20:00',
			])
			->assertDontSee('11:00 - 13:00')
			->assertDontSee('17:00 - 19:00')
			->assertSee($pista->nombre)
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que no se muestran resultados de reservas disponible a usuarios no autenticados
	 */
	public function test_no_muestra_reservas_disponibles_usuario_no_autenticado()
	{
		$response = $this->post(route('reservas.search'), [
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
		]);

		$response->assertStatus(302)->assertRedirect(route('login'))->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que no se muestran reservas disponibles para una fecha con en la que todos los tramos están reservados
	 */
	public function test_no_muestra_reservas_disponibles_para_fecha_todos_reservados()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 120,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '10:00',
			'hora_cierre' => '14:00',
		]);

		Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDay()->format('Y-m-d'),
			'hora_inicio' => '10:00',
            'hora_fin' => '12:00',
		]);

		Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDay()->format('Y-m-d'),
			'hora_inicio' => '12:00',
			'hora_fin' => '14:00',
		]);

		$response = $this->post(route('reservas.search'), [
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
		]);

		$response->assertStatus(200)->assertViewIs('reservas.search')
			->assertDontSee("Reservar")
			->assertSee("No hay reservas disponibles para este día")
			->assertDontSee("10:00 - 12:00")
			->assertDontSee("12:00 - 14:00")
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que no se muestran reservas disponibles para una fecha sin pistas
	 */
	public function test_no_muestra_reservas_disponibles_para_fecha_sin_pistas()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$response = $this->post(route('reservas.search'), [
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
		]);

		$response->assertStatus(200)->assertViewIs('reservas.search')
			->assertDontSee("Reservar")
			->assertSee("No hay reservas disponibles para este día")
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que no se muestran reservas disponibles para una fecha anterior a la actual
	 */
	public function test_no_muestra_reservas_disponibles_para_fecha_anterior()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$response = $this->post(route('reservas.search'), [
			'fecha_reserva' => now()->subDays(1)->format('Y-m-d'),
		]);

		$response->assertSessionHasErrors('fecha_reserva')
			->assertStatus(302);
	}

	/**
	 * Test que comprueba que se puede hacer una reserva
	 */
	public function test_hace_reserva()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '10:00',
			'hora_cierre' => '17:00',
		]);

		$response = $this->post(route('reservas.store'), [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '11:00',
			'hora_fin' => '12:00',
		]);

		$response->assertStatus(302)->assertSessionHasNoErrors();

		$this->assertDatabaseHas('reservas', [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '11:00',
			'hora_fin' => '12:00',
			'cancelada' => false,
			'tipo_partido' => null,
			'user_id' => $user->id,
		]);
	}

	/**
	 * Test que comprueba que se puede hacer una reserva en la primera franja horaria
	 */
	public function test_hace_reserva_en_primera_franja_horaria()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '10:00',
			'hora_cierre' => '17:00',
		]);

		$response = $this->post(route('reservas.store'), [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
		]);

		$response->assertStatus(302)->assertSessionHasNoErrors();

		$this->assertDatabaseHas('reservas', [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
			'cancelada' => false,
			'tipo_partido' => null,
			'user_id' => $user->id,
		]);
	}

	/**
	 * Test que comprueba que no se puede hacer una reserva si no se está autenticado
	 */
	public function test_no_hace_reserva_no_autenticado()
	{
		$pista = Pista::factory()->create();

		$response = $this->post(route('reservas.store'), [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
		]);

		$response->assertStatus(302)->assertRedirect(route('login'))->assertSessionHasNoErrors();

		$this->assertDatabaseMissing('reservas', [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
		]);
	}

	/**
	 * Test que comprueba que no se puede hacer una reserva con datos incorrectos
	 */
	public function test_no_hace_reserva_datos_incorrectos()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$response = $this->post(route('reservas.store'), [
			'pista_id' => 9999,
			'fecha_reserva' => now()->subDays(1)->format('Y-m-d'),
			'hora_inicio' => '15:00',
			'hora_fin' => '16:00',
		]);

		$response->assertSessionHasErrors('fecha_reserva', 'pista_id')->assertStatus(302);

		$this->assertDatabaseMissing('reservas', [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
		]);
	}

	/**
	 * Test que comprueba que no se puede hacer una reserva en un tramo horario no permitido
	 */
	public function test_no_hace_reserva_tramo_horario_no_permitido(){
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '08:00',
			'hora_cierre' => '17:00',
		]);

		$response = $this->post(route('reservas.store'), [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:30',
			'hora_fin' => '09:30',
		]);

		$response->assertStatus(302)
			->assertSessionHasErrors([
				'hora_inicio' => 'El tramo 08:30–09:30 no está definido o no es válido.',
			]);

		$this->assertDatabaseMissing('reservas', [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:30',
			'hora_fin' => '09:30',
			'cancelada' => false,
			'tipo_partido' => null,
			'user_id' => $user->id,
		]);
	}

	/**
	 * Test que comprueba que no se puede hacer una reserva que exceda la duración de la pista
	 */
	public function test_no_hace_reserva_excede_duracion(){
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 90,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '08:00',
			'hora_cierre' => '17:00',
		]);

		$response = $this->post(route('reservas.store'), [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '09:30',
			'hora_fin' => '13:30',
		]);

		$response->assertStatus(302)
			->assertSessionHasErrors([
				'hora_inicio' => 'El tramo 09:30–13:30 no está definido o no es válido.',
			]);

		$this->assertDatabaseMissing('reservas', [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '09:30',
			'hora_fin' => '13:30',
			'cancelada' => false,
			'tipo_partido' => null,
			'user_id' => $user->id,
		]);
	}

	/**
	 * Test que comprueba que no se puede hacer una reserva en un tramo horario ya reservado
	 */
	public function test_no_hace_reserva_tramo_horario_reservado()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '08:00',
			'hora_cierre' => '17:00',
		]);

		Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
		]);

		$response = $this->post(route('reservas.store'), [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
		]);

		$response->assertStatus(302)
			->assertSessionHasErrors([
				'hora_inicio' => 'El tramo 08:00–09:00 ya está reservado.',
			]);
	}

	/**
	 * Test que comprueba que se puede hacer una reserva para hoy en un tramo horario libre
	 */
	public function test_hace_reserva_dia_actual_hora_libre()
	{
		$fixedNow = Carbon::today()->setTime(9, 0, 0);
		Carbon::setTestNow($fixedNow);

		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_hoy = now()->format('w') -1;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_hoy,
			'hora_apertura' => '05:00',
			'hora_cierre' => '17:00',
		]);

		$response = $this->post(route('reservas.store'), [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->format('Y-m-d'),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
		]);

		$response->assertStatus(302)->assertSessionHasNoErrors();

		$this->assertDatabaseHas('reservas', [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->format('Y-m-d'),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
		]);
	}

	/**
	 * Test que comprueba que si la reserva es para el día de hoy, la hora de inicio no puede ser menor que la hora actual
	 */
	public function test_no_hace_reserva_dia_actual_hora_inicio_menor_hora_actual(){
		
		$fixedNow = Carbon::today()->setTime(12, 0, 0);
        Carbon::setTestNow($fixedNow);

		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_hoy = now()->format('w') -1;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_hoy,
			'hora_apertura' => '05:00',
			'hora_cierre' => '17:00',
		]);

		$response = $this->post(route('reservas.store'), [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->format('Y-m-d'),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
		]);

		$response->assertStatus(302)
            ->assertSessionHasErrors([
				'hora_inicio' => 'El tramo 10:00–11:00 no está definido o no es válido.',
			]);

		$this->assertDatabaseMissing('reservas', [
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->format('Y-m-d'),
			'hora_inicio' => '10:00',
			'hora_fin' => '11:00',
		]);
    }

	/**
	 * Test que comprueba que se puede visualizar una reserva próxima
	 */
	public function test_muestra_reserva_proxima()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '10:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '11:00',
			'hora_fin' => '12:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		$response = $this->get(route('reservas.show', $reserva->id));

		$response->assertStatus(200)->assertViewIs('reservas.show')
			->assertSee($pista->nombre)
			->assertSee('11:00')
			->assertSee('12:00')
			->assertSee('Por determinar')
			->assertSee('Pendiente')
			->assertDontSee('Añadir/Editar Jugadores y Resultado')
			->assertSee('Cancelar')
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se puede visualizar una reserva cancelada
	 */
	public function test_muestra_reserva_cancelada()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '10:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '11:00',
			'hora_fin' => '12:00',
			'cancelada' => true,
			'tipo_partido' => null,
		]);

		$response = $this->get(route('reservas.show', $reserva->id));

		$response->assertStatus(200)->assertViewIs('reservas.show')
			->assertSee($pista->nombre)
			->assertSee('11:00')
			->assertSee('12:00')
			->assertSee('Por determinar')
			->assertSee('Cancelada')
			->assertDontSee('Añadir/Editar Jugadores y Resultado')
			->assertDontSee('Cancelar')
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se puede visualizar una reserva en juego
	 */
	public function test_muestra_reserva_en_juego()
	{
		$fixedNow = Carbon::today()->setTime(12, 0, 0);
        Carbon::setTestNow($fixedNow);

		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 120,
		]);

		$dia_semana_hoy = now()->format('w') -1;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_hoy,
			'hora_apertura' => '05:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->format('Y-m-d'),
			'hora_inicio' => '11:00',
			'hora_fin' => '13:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		$response = $this->get(route('reservas.show', $reserva->id));

		$response->assertStatus(200)->assertViewIs('reservas.show')
			->assertSee($pista->nombre)
			->assertSee('En juego')
			->assertDontSee('Añadir/Editar Jugadores y Resultado')
			->assertDontSee('Cancelar')
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se puede visualizar una reserva jugada
	 */
	public function test_muestra_reserva_jugada()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'hora_inicio' => '11:00',
			'hora_fin' => '12:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		$response = $this->get(route('reservas.show', $reserva->id));

		$response->assertStatus(200)->assertViewIs('reservas.show')
			->assertSee($pista->nombre)
			->assertSee('Jugada')
			->assertSee('Añadir/Editar Jugadores y Resultado')
			->assertDontSee('Cancelar')
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que no se puede visualizar una reserva de otro usuario
	 */
	public function test_no_muestra_reserva_otro_usuario()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'cliente',
		]);
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		/** @var \App\Models\User $user2 */
		$user2 = User::factory()->create([
			'role' => 'cliente',
		]);
		$this->actingAs($user2);

		$response = $this->get(route('reservas.show', $reserva->id));

		$response->assertStatus(403)->assertForbidden();
	}

	/**
	 * Test que comprueba que se puede visualizar una reserva de otro usuario 
	 * siendo administrador
	 */
	public function test_muestra_reserva_otro_usuario_siendo_administrador()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		/** @var \App\Models\User $userAdmin */
		$userAdmin = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($userAdmin);

		$response = $this->get(route('reservas.show', $reserva->id));

		$response->assertStatus(200)->assertViewIs('reservas.show')
			->assertSee($pista->nombre)
			->assertSee('Jugada')
			->assertSee('Añadir/Editar Jugadores y Resultado')
			->assertDontSee('Cancelar')
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se ve el boton de ver torneo y el nombre del torneo
	 * si la reserva es de un torneo
	 */
	public function test_muestra_boton_ver_torneo_en_reserva(){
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

		$reserva = Reserva::factory()->create([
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

		TorneoPartido::factory()->create([
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva->id,
			'participante_a_id' => $jugador_torneo_1->id,
			'participante_b_id' => $jugador_torneo_2->id,
		]);

		$response = $this->get(route('reservas.show', $reserva->id));
		$response->assertStatus(200)->assertViewIs('reservas.show')
			->assertSee($pista->nombre)
			->assertSeeHtml('<strong>Torneo: </strong>' . $torneo->nombre)
			->assertSee('Ir al Torneo')
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que no se puede visualizar una reserva que no existe
	 */
	public function test_no_muestra_reserva_no_existe()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$response = $this->get(route('reservas.show', 1));

		$response->assertStatus(404)->assertNotFound();
	}

	/**
	 * Test que comprueba que se puede cancelar una reserva
	 */
	public function test_cancela_reserva()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		$response = $this->delete(route('reservas.cancel', $reserva->id));

		$response->assertStatus(302)->assertRedirect(route('reservas.index'))->assertSessionHasNoErrors();

		$this->assertDatabaseHas('reservas', [
			'id' => $reserva->id,
			'cancelada' => true,
		]);
	}

	/**
	 * Test que comprueba que no se puede cancelar una reserva de otro usuario
	 */
	public function test_no_cancela_reserva_otro_usuario()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		/** @var \App\Models\User $user2 */
		$user2 = User::factory()->create([
			'role' => 'cliente',
		]);
		$this->actingAs($user2);

		$response = $this->delete(route('reservas.cancel', $reserva->id));

		$response->assertStatus(403)->assertForbidden();

		$this->assertDatabaseHas('reservas', [
			'id' => $reserva->id,
			'cancelada' => false,
		]);
	}

	/**
	 * Test que comprueba que no se puede cancelar una reserva no autenticado
	 */
	public function test_no_cancela_reserva_no_autenticado()
	{
		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		$response = $this->delete(route('reservas.cancel', $reserva->id));

		$response->assertStatus(302)->assertRedirect(route('login'));

		$this->assertDatabaseHas('reservas', [
			'id' => $reserva->id,
			'cancelada' => false,
		]);
	}

	/**
	 * Test que comprueba que se puede cancelar una reserva de otro usuario
	 * siendo administrador
	 */
	public function test_cancela_reserva_siendo_admin(){
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'user_id' => $user->id,
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		/** @var \App\Models\User $userAdmin */
		$userAdmin = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($userAdmin);

		$response = $this->delete(route('reservas.cancel', $reserva->id));

		$response->assertStatus(302)->assertRedirect(route('reservas.index'))->assertSessionHasNoErrors();

		$this->assertDatabaseHas('reservas', [
			'id' => $reserva->id,
			'cancelada' => true,
		 ]);
	}

	/**
	 * Test que comprueba que no se puede cancelar una reserva que no existe
	 */
	public function test_no_cancela_reserva_no_existe()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$response = $this->delete(route('reservas.cancel', 1));

		$response->assertStatus(404)->assertNotFound();
	}

	/**
	 * Test que comprueba que se renderiza la vista de añadir jugadores
	 */
	public function test_muestra_vista_anadir_jugadores()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		$response = $this->get(route('reservas.addPlayers', $reserva->id));

		$response->assertStatus(200)->assertViewIs('reservas.add_players')
			->assertSee("Seleccionar Tipo de Partido")
			->assertSee('Jugadores Seleccionados')
			->assertSee('Guardar Jugadores')
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que no se renderiza la vista de añadir jugadores si no es la reserva del usuario
	 */
	public function test_no_muestra_vista_anadir_jugadores_otro_usuario()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		/** @var \App\Models\User $user2 */
		$user2 = User::factory()->create([
			'role' => 'cliente',
		]);
		$this->actingAs($user2);

		$response = $this->get(route('reservas.addPlayers', $reserva->id));

		$response->assertStatus(403);
	}

	/**
	 * Test que comprueba que no se renderiza la vista de añadir jugadores si no está autenticado
	 */
	public function test_no_muestra_vista_anadir_jugadores_no_autenticado()
	{
		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		$response = $this->get(route('reservas.addPlayers', $reserva->id));

		$response->assertStatus(302)->assertRedirect(route('login'));
	}

	/**
	 * Test que comprueba que no se renderiza la vista de añadir jugadores si la reserva no existe
	 */
	public function test_no_muestra_vista_anadir_jugadores_no_existe()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$response = $this->get(route('reservas.addPlayers', 1));

		$response->assertStatus(404)->assertNotFound();
	}

	/**
	 * Test que comprueba que no se renderiza la vista de añadir jugadores a una reserva que no esta "Jugada"
	 */
	public function test_no_muestra_vista_anadir_jugadores_no_esta_jugada()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_mañana = (now()->addDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_mañana,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->addDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		$response = $this->get(route('reservas.addPlayers', $reserva->id));

		$response->assertStatus(403)->assertForbidden();
	}

	/**
	 * Test que comprueba que se renderiza la vista de añadir jugadores a una reserva 
	 * si eres administrador
	 */
	public function test_muestra_vista_anadir_jugadores_siendo_administrador()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDays(1)->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
			'user_id' => $user->id,
		]);

		/** @var \App\Models\User $userAdmin */
		$userAdmin = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($userAdmin);

		$response = $this->get(route('reservas.addPlayers', $reserva->id));

		$response->assertStatus(200)->assertViewIs('reservas.add_players')
			->assertSee("Seleccionar Tipo de Partido")
			->assertSee('Jugadores Seleccionados')
			->assertSee('Guardar Jugadores')
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se muestran los jugadores de una reserva
	 */
	public function test_muestra_jugadores_reserva()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();

		/** @var \App\Models\User $user2 */
		$user2 = User::factory()->create();

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$this->actingAs($user);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => 'individual',
			'user_id' => $user->id,
		]);

		$jugador1 = Jugador::factory()->create([
			'nombre' => $user->name,
			'user_id' => $user->id,
			'reserva_id' => $reserva->id,
			'es_local' => true,
		]);
		
		$jugador2 = Jugador::factory()->create([
			'nombre' => $user2->name,
			'user_id' => $user2->id,
			'reserva_id' => $reserva->id,
			'es_local' => false,
		]);

		$response = $this->get(route('reservas.addPlayers', $reserva->id));

		$response->assertStatus(200)->assertViewIs('reservas.add_players')
			->assertSee($jugador1->nombre)
			->assertSee($jugador2->nombre)
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se muestran los sets de una reserva
	 */
	public function test_muestra_sets_reserva()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();

		/** @var \App\Models\User $user2 */
		$user2 = User::factory()->create();

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$this->actingAs($user);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => 'individual',
			'user_id' => $user->id,
		]);

		Jugador::factory()->create([
			'nombre' => $user->name,
			'user_id' => $user->id,
			'reserva_id' => $reserva->id,
			'es_local' => true,
		]);
		
		Jugador::factory()->create([
			'nombre' => $user2->name,
			'user_id' => $user2->id,
			'reserva_id' => $reserva->id,
			'es_local' => false,
		]);

		$set1 = Set::factory()->create([
			'reserva_id' => $reserva->id,
			'set_numero' => 1,
			'resultado_local' => 6,
			'resultado_visitante' => 4,
		]);

		$set2 = Set::factory()->create([
			'reserva_id' => $reserva->id,
			'set_numero' => 2,
			'resultado_local' => 7,
			'resultado_visitante' => 5,
		]);

		$response = $this->get(route('reservas.addPlayers', $reserva->id));

		$response->assertStatus(200)->assertViewIs('reservas.add_players')
			->assertSee($set1->resultado_local)
			->assertSee($set1->resultado_visitante)
			->assertSee($set2->resultado_local)
			->assertSee($set2->resultado_visitante)
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se puede definir el tipo de partido de una reserva
	 */
	public function test_define_tipo_partido()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
			'user_id' => $user->id,
		]);


		$response = $this->post(route('reservas.setTipoPartido', $reserva->id), [
			'tipo_partido' => 'individual',
		]);

		$response->assertStatus(302)->assertRedirect(route('reservas.addPlayers', $reserva->id))
			->assertSessionHasNoErrors();

		$this->assertDatabaseHas('reservas', [
			'id' => $reserva->id,
			'tipo_partido' => 'individual',
		]);
	}

	/**
	 * Test que comprueba que no se puede definir el tipo de partido de una reserva no autenticado
	 */
	public function test_no_define_tipo_partido_no_autenticado()
	{
		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
		]);

		$response = $this->post(route('reservas.setTipoPartido', $reserva->id), [
			'tipo_partido' => 'individual',
		]);

		$response->assertStatus(302)->assertRedirect(route('login'));

		$this->assertDatabaseHas('reservas', [
			'id' => $reserva->id,
			'tipo_partido' => null,
		]);
	}

	/**
	 * Test que comprueba que no se puede definir el tipo de partido de una reserva que no existe
	 */
	public function test_no_define_tipo_partido_no_existe()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$response = $this->post(route('reservas.setTipoPartido', 1), [
			'tipo_partido' => 'individual',
		]);

		$response->assertStatus(404)->assertNotFound();
	}

	/**
	 * Test que comprueba que no se puede definir el tipo de partido de una reserva que no es del usuario
	 */
	public function test_no_define_tipo_partido_no_es_del_usuario()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$this->actingAs($user);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => null,
			'user_id' => $user->id,
		]);


		/** @var \App\Models\User $user2 */
		$user2 = User::factory()->create([
			'role' => 'cliente',
		]);
		$this->actingAs($user2);

		$response = $this->post(route('reservas.setTipoPartido', $reserva->id), [
			'tipo_partido' => 'individual',
		]);

		$response->assertStatus(403)->assertForbidden();

		$this->assertDatabaseHas('reservas', [
			'id' => $reserva->id,
			'tipo_partido' => null,
		]);
	}

	/**
	 * Test que comprueba que no se puede definir el tipo de partido de una reserva 
	 * que esta asociada a un torneo
	 */
	public function test_no_define_tipo_partido_reserva_asociada_a_torneo()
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

		$reserva = Reserva::factory()->create([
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

		TorneoPartido::factory()->create([
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva->id,
			'participante_a_id' => $jugador_torneo_1->id,
			'participante_b_id' => $jugador_torneo_2->id,
		]);

		
		$response = $this->post(route('reservas.setTipoPartido', $reserva->id), [
			'tipo_partido' => 'individual',
		]);

		$response->assertStatus(403)->assertForbidden();
	}

	/**
	 * Test que comprueba que no se muestra en la vista la opción de definir el tipo de partido
	 * si la reserva esta asociada a un torneo
	 */
	public function test_no_muestra_definir_tipo_partido_reserva_asociada_a_torneo()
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

		$reserva = Reserva::factory()->create([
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

		TorneoPartido::factory()->create([
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva->id,
			'participante_a_id' => $jugador_torneo_1->id,
			'participante_b_id' => $jugador_torneo_2->id,
		]);

		
		$response = $this->get(route('reservas.addPlayers', $reserva->id));

		$response->assertStatus(200)->assertViewIs('reservas.add_players')
			->assertDontSee('Seleccionar Tipo de Partido')
			->assertSessionHasNoErrors();
	}

	/**
	 * Test que comprueba que se pueden eliminar jugadores de una reserva
	 */
	public function test_elimina_jugador_reserva()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$this->actingAs($user);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => 'individual',
			'user_id' => $user->id,
		]);

		$jugador = Jugador::factory()->create([
			'nombre' => $user->name,
			'user_id' => $user->id,
			'reserva_id' => $reserva->id,
			'es_local' => true,
		]);

		$response = $this->delete(route('reservas.eliminarJugadores', $reserva->id));

		$response->assertStatus(302)->assertRedirect(route('reservas.addPlayers', $reserva->id))
			->assertSessionHasNoErrors();

		$this->assertDatabaseMissing('jugadores', [
			'id' => $jugador->id,
		]);
	}

	/**
	 * Test que comprueba que no se pueden eliminar jugadores de una reserva no autenticado
	 */
	public function test_no_elimina_jugador_reserva_no_autenticado()
	{
		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => 'individual',
		]);

		Jugador::factory()->create([
			'reserva_id' => $reserva->id,
			'es_local' => true,
		]);

		$response = $this->delete(route('reservas.eliminarJugadores', $reserva->id));

		$response->assertStatus(302)->assertRedirect(route('login'));
	}

	/**
	 * Test que comprueba que no se pueden eliminar jugadores de una reserva que no existe
	 */
	public function test_no_elimina_jugador_reserva_no_existe()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$response = $this->delete(route('reservas.eliminarJugadores', 1));

		$response->assertStatus(404)->assertNotFound();
	}

	/**
	 * Test que comprueba que no se pueden eliminar jugadores de una reserva que no es del usuario
	 */
	public function test_no_elimina_jugador_reserva_no_es_del_usuario()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create();
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'duracion_reserva' => 60,
		]);

		$dia_semana_ayer = (now()->subDay()->dayOfWeekIso + 6) % 7;

		PistaHorario::factory()->create([
			'pista_id' => $pista->id,
			'dia_semana' => $dia_semana_ayer,
			'hora_apertura' => '07:00',
			'hora_cierre' => '17:00',
		]);

		$reserva = Reserva::factory()->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => now()->subDay()->format('Y-m-d'),
			'hora_inicio' => '08:00',
			'hora_fin' => '09:00',
			'cancelada' => false,
			'tipo_partido' => 'individual',
			'user_id' => $user->id,
		]);

		Jugador::factory()->create([
			'nombre' => $user->name,
			'user_id' => $user->id,
			'reserva_id' => $reserva->id,
			'es_local' => true,
		]);

		/** @var \App\Models\User $user2 */
		$user2 = User::factory()->create([
			'role' => 'cliente',
		]);
		$this->actingAs($user2);

		$response = $this->delete(route('reservas.eliminarJugadores', $reserva->id));

		$response->assertStatus(403)->assertForbidden();
	}

	
	/**
	 * Test que comprueba que no se puede eliminar los jugadores de una reserva
	 * que esta asociada a un torneo
	 */
	public function test_no_elimina_jugadores_reserva_asociada_a_torneo()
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

		$reserva = Reserva::factory()->create([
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

		TorneoPartido::factory()->create([
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva->id,
			'participante_a_id' => $jugador_torneo_1->id,
			'participante_b_id' => $jugador_torneo_2->id,
		]);

		
		$response = $this->delete(route('reservas.eliminarJugadores', $reserva->id));

		$response->assertStatus(403)->assertForbidden();
	}

	/**
	 * Test que comprueba que no se muestra en la vista la opción de eliminar jugadores
	 * si la reserva esta asociada a un torneo
	 */
	public function test_no_muestra_eliminar_jugadores_reserva_asociada_a_torneo()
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

		$reserva = Reserva::factory()->create([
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

		TorneoPartido::factory()->create([
			'torneo_id' => $torneo->id,
			'reserva_id' => $reserva->id,
			'participante_a_id' => $jugador_torneo_1->id,
			'participante_b_id' => $jugador_torneo_2->id,
		]);

		
		$response = $this->get(route('reservas.addPlayers', $reserva->id));

		$response->assertStatus(200)->assertViewIs('reservas.add_players')
			->assertDontSee('Eliminar Jugadores y Volver a Introducir')
			->assertSessionHasNoErrors();
	}
	
}
