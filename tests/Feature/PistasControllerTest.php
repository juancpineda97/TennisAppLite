<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Pista;
use App\Models\User;
use App\Models\Reserva;
use Carbon\Carbon;
use App\Models\PistaHorario;
use App\Models\PistaCierre;
use Illuminate\Support\Arr;

class PistasControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

	/**
	 * Test que comprueba que se pueden ver las pistas si eres administrador
	 */
	public function test_muestra_pistas_correctamente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
        $this->actingAs($user);
		
		$pistas = Pista::factory()->count(5)->create();

		$response = $this->get(route('pistas.index'));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.index');

		foreach ($pistas as $pista) {
			$response->assertSee($pista->nombre);
		}
	}

	/**
	 * Test que comprueba que no si no hay pistas no se ve ninguna
	 */
	public function test_no_hay_pistas()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$response = $this->get(route('pistas.index'));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.index');
		$response->assertSee('No hay pistas');
	}

	/**
	 * Test que comprueba que no se pueden ver las pistas si eres cliente
	 */
	public function test_usuario_sin_permiso_no_puede_ver_pistas()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'cliente']);
		$this->actingAs($user);

		$response = $this->get(route('pistas.index'));

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que se puede ver el botón de crear pista si eres administrador
	 */
	public function test_usuario_administrador_puede_ver_boton_crear_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$response = $this->get(route('pistas.index'));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertSee('Añadir Pista');
	}

	/**
	 * Test que comprueba que se puede ver una pista existente
	 */
	public function test_muestra_pista_existente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->get(route('pistas.show', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.show');
		$response->assertViewHas('pista', $pista);
		$response->assertSee($pista->nombre);
		$response->assertSee($pista->descripcion);
	}

	/**
	 * Test que comprueba que un cliente no puede ver una pista existente
	 */
	public function test_usuario_sin_permiso_no_puede_ver_pista_existente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'cliente']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->get(route('pistas.show', $pista->id));

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que se muestra un error para una pista no existente
	 */
	public function test_muestra_error_para_pista_no_existente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$response = $this->get(route('pistas.show', 999));
		$response->assertStatus(404);
		$response->assertNotFound();
	}

	/**
	 * Test que comprueba que el administrador puede ver los botones de editar y eliminar
	 */
	public function test_usuario_con_permiso_puede_ver_botones_editar_y_eliminar()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->get(route('pistas.show', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.show');
		$response->assertViewHas('pista', $pista);
		$response->assertSee('Editar');
		$response->assertSee('Eliminar');
	}

	/**
	 * Test que comprueba que se ven las reservas para hoy de la pista
	 */
	public function test_muestra_reservas_hoy()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$hoy = Carbon::today();

		$pista = Pista::factory()->create();

		$reservas = Reserva::factory()->count(5)->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => $hoy->toDateString(),
		]);

		$response = $this->get(route('pistas.show', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.show');
		$response->assertViewHas('pista', $pista);

		foreach ($reservas as $reserva) {
			$response->assertSee($reserva->hora);
			$response->assertSeeHtml("Estado:</span> " . $reserva->estado);
			$response->assertSee("Ver Detalles");
		}
	}

	/**
	 * Test que comprueba que se ven los horarios de la pista
	 */
	public function test_muestra_horarios_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$horarios = PistaHorario::factory()->count(3)->create([
            'pista_id' => $pista->id,
        ]);

		$response = $this->get(route('pistas.show', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.show');
		$response->assertViewHas('pista', $pista);
		
		foreach ($horarios as $h) {
            $response->assertSee(Carbon::parse($h->hora_apertura)->format('H:i'));
            $response->assertSee(Carbon::parse($h->hora_cierre)->format('H:i'));
        }
	}

	/**
	 * Test que comprueba que no se ven los horarios de la pista si no tiene
	 */
	public function test_no_muestra_horarios_pista_sin_horarios()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->get(route('pistas.show', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.show');
		$response->assertViewHas('pista', $pista);
		$response->assertSee('No hay horarios definidos.');
	}

	/**
	 * Test que comprueba que se ven los cierres de la pista
	 */
	public function test_muestra_cierres_de_pista()
    {
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$cierres = PistaCierre::factory()->count(2)->create([
            'pista_id' => $pista->id,
        ]);

		$response = $this->get(route('pistas.show', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.show');
		$response->assertViewHas('pista', $pista);
		
		foreach ($cierres as $c) {
            $response->assertSee(Carbon::parse($c->fecha_cierre)->format('d/m/Y'));
            $response->assertSee($c->motivo);
        }
	}

	/**
	 * Test que comprueba que no se ven los cierres de la pista si no tiene
	 */
	public function test_no_muestra_cierres_pista_sin_cierres()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->get(route('pistas.show', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.show');
		$response->assertViewHas('pista', $pista);
		$response->assertSee('No hay cierres programados.');
	}
	
	/**
	 * Test que comprueba que se ven los botones para ver las reservas de la pista
	 */	
	public function test_usuario_con_permiso_puede_ver_reservas()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->get(route('pistas.show', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.show');
		$response->assertViewHas('pista', $pista);
		$response->assertSee('Ver Reservas Anteriores');
		$response->assertSee('Ver Próximas Reservas');
	}

	/**
	 * Test que comprueba que se pueden ver las reservas anteriores de la pista
	 */
	public function test_muestra_reservas_anteriores()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$hoy = Carbon::today();

		$pista = Pista::factory()->create();

		$reservas = Reserva::factory()->count(5)->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => $hoy->subDays(1)->toDateString(),
		]);

		$reservas = Reserva::factory()->count(5)->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => $hoy->subDays(5)->toDateString(),
		]);

		$response = $this->get(route('pistas.reservas.anteriores', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.reservas');
		$response->assertViewHas('pista', $pista);

		foreach ($reservas as $reserva) {
			$response->assertSee($reserva->hora);
			$response->assertSeeHtml("Estado:</span> " . $reserva->estado);
			$response->assertSee("Ver Detalles");
		}
	}

	/**
	 * Test que comprueba que no se pueden ver reservas anteriores de la pista si no tiene
	 */
	public function test_no_hay_reservas_anteriores()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->get(route('pistas.reservas.anteriores', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.reservas');
		$response->assertViewHas('pista', $pista);
		$response->assertSee('No hay reservas.');
	}

	/**
	 * Test que comprueba que un usuario cliente no puede ver reservas anteriores de una pista
	 */
	public function test_usuario_sin_permiso_no_puede_ver_reservas_anteriores()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'cliente']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->get(route('pistas.reservas.anteriores', $pista->id));

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que se pueden ver las reservas futuras de la pista
	 */
	public function test_muestra_reservas_futuras()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$hoy = Carbon::today();

		$pista = Pista::factory()->create();

		$reservas = Reserva::factory()->count(5)->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => $hoy->addDays(1)->toDateString(),
		]);

		$reservas = Reserva::factory()->count(5)->create([
			'pista_id' => $pista->id,
			'fecha_reserva' => $hoy->addDays(5)->toDateString(),
		]);

		$response = $this->get(route('pistas.reservas.futuras', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.reservas');
		$response->assertViewHas('pista', $pista);

		foreach ($reservas as $reserva) {
			$response->assertSee($reserva->hora);
			$response->assertSeeHtml("Estado:</span> " . $reserva->estado);
			$response->assertSee("Ver Detalles");
		}
	}

	/**
	 * Test que comprueba que no se pueden ver reservas futuras de la pista si no tiene
	 */
	public function test_no_hay_reservas_futuras()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->get(route('pistas.reservas.futuras', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.reservas');
		$response->assertViewHas('pista', $pista);
		$response->assertSee('No hay reservas.');
	}

	/**
	 * Test que comprueba que un usuario cliente no puede ver reservas futuras de una pista
	 */
	public function test_usuario_sin_permiso_no_puede_ver_reservas_futuras()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'cliente']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->get(route('pistas.reservas.futuras', $pista->id));

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que se puede ver el formulario de creación de pista
	 */
	public function test_puede_ver_formulario_creacion_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$response = $this->get(route('pistas.create'));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.create');
	}

	/**
	 * Test que comprueba que un usuario sin permiso no puede ver el formulario de creación de pista
	 */
	public function test_usuario_sin_permiso_no_puede_ver_formulario_creacion_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'cliente']);
		$this->actingAs($user);

		$response = $this->get(route('pistas.create'));

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que se puede crear una pista
	 */
	public function test_puede_crear_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->make();

		$response = $this->post(route('pistas.store'), $pista->toArray());

		$response->assertStatus(302);
		$response->assertSessionHasNoErrors();
		$response->assertSessionHas('success', 'Pista creada');
		$response->assertRedirect(route('pistas.index'));
		$this->assertDatabaseHas('pistas', ['nombre' => $pista->nombre]);
	}

	/**
	 * Test que comprueba que se puede crear una pista con horarios y cierres
	 */
	public function test_puedes_crear_pista_con_horarios_y_cierres()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->raw();

		$pista['horarios'] = [
			['dia_semana' => 0, 'hora_apertura' => '08:00', 'hora_cierre' => '22:00'],
			['dia_semana' => 1, 'hora_apertura' => '08:00', 'hora_cierre' => '22:00'],
			['dia_semana' => 2, 'hora_apertura' => '08:00', 'hora_cierre' => '22:00'],
		];

		$pista['cierres'] = [
			['fecha_cierre' => Carbon::tomorrow()->toDateString(), 'motivo' => 'Mantenimiento'],
			['fecha_cierre' => Carbon::now()->addMonth()->toDateString(), 'motivo' => 'Evento especial'],
		];

		$response = $this->post(route('pistas.store'), $pista);

		$response->assertStatus(302);
		$response->assertSessionHasNoErrors();
		$response->assertSessionHas('success', 'Pista creada');
		$response->assertRedirect(route('pistas.index'));

		// Ahora recupero la pista real que se creó
		$pistaCreada = Pista::where('nombre', $pista['nombre'])->firstOrFail();
		$this->assertDatabaseCount('pistas', 1);

		foreach ([0,1,2] as $dia) {
			$this->assertDatabaseHas('pista_horarios', [
				'pista_id'   => $pistaCreada->id,
				'dia_semana' => $dia,
				'hora_apertura' => $pista['horarios'][$dia]['hora_apertura'],
				'hora_cierre'   => $pista['horarios'][$dia]['hora_cierre'],
			]);
		}

		foreach ($pista['cierres'] as $cierre) {
			$this->assertDatabaseHas('pista_cierres', [
				'pista_id'     => $pistaCreada->id,
				'fecha_cierre' => $cierre['fecha_cierre'],
				'motivo'       => $cierre['motivo'],
			]);
		}

		$this->assertDatabaseHas('pistas', ['nombre' => $pista['nombre']]);
		$this->assertDatabaseCount('pista_horarios', 3);
		$this->assertDatabaseCount('pista_cierres', 2);
		$this->assertDatabaseCount('pistas', 1);
	}


	/**
	 * Test que comprueba errores al crear una pista sin horarios y cierres
	 */
	public function test_errores_creacion_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->make(['nombre' => '',
										'tipo' => '',
										'duracion_reserva' => '',
										'coste' => '']);

		$response = $this->post(route('pistas.store'), $pista->toArray());

		$response->assertSessionHasErrors('nombre');
		$response->assertSessionHasErrors('tipo');
		$response->assertSessionHasErrors('duracion_reserva');
		$response->assertSessionHasErrors('coste');
		$response->assertStatus(302);
		$response->assertRedirect();
	}

	/**
	 * Test que comprueba que la duración de la reserva no puede ser mayor que la diferencia entre apertura y cierre de algún tramo
	 */
	public function test_duracion_reserva_no_puede_ser_mayor_que_tiempo_entre_apertura_y_cierre_de_tramos()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$datos = Pista::factory()->raw([
        	'duracion_reserva' => 120,
		]);

		$datos['horarios'] = [
			['dia_semana' => 1, 'hora_apertura' => '08:00', 'hora_cierre' => '09:00'],
		];

		$response = $this->post(route('pistas.store'), $datos);
		$response->assertSessionHasErrors([
			'horarios.duracion_reserva' => 'La duración de la reserva no puede exceder 60 minutos en el tramo de horas 08:00 - 09:00.',
		]);
		$response->assertStatus(302);
		$response->assertRedirect();

		$this->assertDatabaseCount('pistas', 0);
	}

	/**
	 * Test que comprueba que la duración de la reserva puede ser igual a la diferencia entre apertura y cierre
	 */
	public function test_duracion_reserva_puede_ser_igual_a_tiempo_entre_apertura_y_cierre_de_algun_tramo()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$datos = Pista::factory()->raw([
        	'duracion_reserva' => 120,
		]);

		$datos['horarios'] = [
			['dia_semana' => 1, 'hora_apertura' => '08:00', 'hora_cierre' => '10:00'],
		];

		$response = $this->post(route('pistas.store'), $datos);
		$response->assertSessionHasNoErrors();
		$response->assertStatus(302);

		$this->assertDatabaseCount('pistas', 1);
	}

	/**
	 * Test que comprueba que la duración de la reserva no puede ser menor que 1
	 */
	public function test_duracion_reserva_no_puede_ser_menor_que_1()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->make(['duracion_reserva' => 0]);

		$response = $this->post(route('pistas.store'), $pista->toArray());

		$response->assertSessionHasErrors('duracion_reserva');
		$response->assertStatus(302);
		$response->assertRedirect();
	}

	/**
	 * Test que comprueba que la hora de apertura no puede ser mayor que la de cierre al crear un tramo
	 */
	public function test_hora_apertura_no_puede_ser_mayor_que_hora_cierre_crear_tramo()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$datos = Pista::factory()->raw([
        	'duracion_reserva' => 120,
		]);

		$datos['horarios'] = [
			['dia_semana' => 1, 'hora_apertura' => '08:00', 'hora_cierre' => '07:00'],
		];

		$response = $this->post(route('pistas.store'), $datos);
		
		$response->assertSessionHasErrors([
			'horarios.hora_cierre' => 'La hora de cierre debe ser posterior a la de apertura.',
		]);
		$response->assertStatus(302);
		$response->assertRedirect();

		$this->assertDatabaseCount('pistas', 0);
	}

	/**
	 * Test que comprueba que la hora de apertura no puede ser igual que la de cierre al crear
	 */
	public function test_hora_apertura_no_puede_ser_igual_que_hora_cierre_crear_tramo()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$datos = Pista::factory()->raw([
        	'duracion_reserva' => 120,
		]);

		$datos['horarios'] = [
			['dia_semana' => 1, 'hora_apertura' => '08:00', 'hora_cierre' => '08:00'],
		];

		$response = $this->post(route('pistas.store'), $datos);
		
		$response->assertSessionHasErrors([
			'horarios.hora_cierre' => 'La hora de cierre debe ser posterior a la de apertura.',
		]);
		$response->assertStatus(302);
		$response->assertRedirect();

		$this->assertDatabaseCount('pistas', 0);
	}

	/**
	 * Test que comprueba que no se puueden crear dos días de cierre iguales
	 */
	public function test_no_se_pueden_crear_dos_dias_de_cierre_iguales(){
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$datos = Pista::factory()->raw([
			'duracion_reserva' => 120,
		]);

		$datos['cierres'] = [
			['fecha_cierre' => Carbon::tomorrow()->toDateString(), 'motivo' => 'Mantenimiento'],
			['fecha_cierre' => Carbon::tomorrow()->toDateString(), 'motivo' => 'Evento especial'],
		];

		$response = $this->post(route('pistas.store'), $datos);
		
		$response->assertSessionHasErrors(['cierres.0.fecha_cierre' , 'cierres.1.fecha_cierre']);
		$response->assertStatus(302);
		$response->assertRedirect();

		$this->assertDatabaseCount('pistas', 0);
	}

	/**
	 * Test que comprueba que un usuario sin permiso no puede crear una pista
	 */
	public function test_usuario_sin_permiso_no_puede_crear_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'cliente']);
		$this->actingAs($user);

		$pista = Pista::factory()->make();

		$response = $this->post(route('pistas.store'), $pista->toArray());

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que se puede ver el formulario de edición de pista
	 */
	public function test_puede_ver_formulario_edicion_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->get(route('pistas.edit', $pista->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('pistas.edit');
		$response->assertViewHas('pista', $pista);
	}

	/**
	 * Test que comprueba que un usuario sin permiso no puede ver el formulario de edición de pista
	 */
	public function test_usuario_sin_permiso_no_puede_ver_formulario_edicion_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'cliente']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->get(route('pistas.edit', $pista->id));

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que no se puede ver el formulario de edición de una pista que no existe
	 */
	public function test_no_se_puede_ver_formulario_edicion_pista_no_existente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$response = $this->get(route('pistas.edit', 999));

		$response->assertStatus(404);
		$response->assertNotFound();
	}

	/**
	 * Test que comprueba que se puede editar una pista
	 */
	public function test_puede_editar_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'nombre' => 'Pista de Prueba',
			'tipo' => 'Césped',
			'duracion_reserva' => 60,
		]);

		$nueva_pista = Pista::factory()->make([
			'nombre' => 'Nueva Pista',
			'tipo' => 'Hierba',
			'duracion_reserva' => 30,
		]);

		$response = $this->put(route('pistas.update', $pista->id), $nueva_pista->toArray());

		$response->assertRedirect(route('pistas.show', $pista->id));
		$response->assertSessionHasNoErrors();
		$response->assertStatus(302);
		$response->assertSessionHas('success', 'Pista actualizada');
		$this->assertDatabaseHas('pistas', ['nombre' => $nueva_pista->nombre, 
											'tipo' => $nueva_pista->tipo,
											'duracion_reserva' => $nueva_pista->duracion_reserva]);
	}

	/**
	 * Test que comprueba que se puede editar una pista con horarios y cierres
	 */
	public function test_puedes_editar_pista_con_horarios_y_cierres(){
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'nombre' => 'Pista de Prueba',
			'tipo' => 'Tierra',
			'duracion_reserva' => 90,
		]);

		$originalHorarios = [
			['pista_id' => $pista->id, 'dia_semana' => 3, 'hora_apertura' => '09:00', 'hora_cierre' => '12:00'],
			['pista_id' => $pista->id, 'dia_semana' => 4, 'hora_apertura' => '14:00', 'hora_cierre' => '18:00'],
		];
		PistaHorario::factory()->createMany($originalHorarios);

		$originalCierre = [
			['pista_id'     => $pista->id,
			'fecha_cierre' => Carbon::today()->addDays(2)->toDateString(),
			'motivo'       => 'Mantenimiento'],
		];
		PistaCierre::factory()->createMany($originalCierre);

		//Estado original de la base de datos
		$this->assertDatabaseCount('pistas', 1);
		$this->assertDatabaseCount('pista_horarios', 2);
    	$this->assertDatabaseCount('pista_cierres',  1);


		$nueva_pista = Pista::factory()->raw([
			'nombre' => 'Pista 2',
			'tipo' => 'Césped',
			'duracion_reserva' => 60,
		]);

		$nueva_pista['horarios'] = [
			['dia_semana' => 0, 'hora_apertura' => '08:00', 'hora_cierre' => '22:00'],
			['dia_semana' => 1, 'hora_apertura' => '08:00', 'hora_cierre' => '22:00'],
			['dia_semana' => 2, 'hora_apertura' => '08:00', 'hora_cierre' => '22:00'],
		];

		$nueva_pista['cierres'] = [
			['fecha_cierre' => Carbon::tomorrow()->toDateString(), 'motivo' => 'Fiesta'],
			['fecha_cierre' => Carbon::now()->addMonth()->toDateString(), 'motivo' => 'Evento especial'],
		];

		$response = $this->put(route('pistas.update', $pista->id), $nueva_pista);

		$response->assertStatus(302);
		$response->assertSessionHasNoErrors();
		$response->assertSessionHas('success', 'Pista actualizada');
		$this->assertDatabaseHas('pistas', ['nombre' => $nueva_pista['nombre'], 
											'tipo' => $nueva_pista['tipo'],
											'duracion_reserva' => $nueva_pista['duracion_reserva']]);

		$this->assertDatabaseCount('pista_horarios', 3);
    	$this->assertDatabaseCount('pista_cierres',  2);
		$this->assertDatabaseCount('pistas', 1);

		$this->assertDatabaseMissing('pista_horarios', $originalHorarios[0]);
    	$this->assertDatabaseMissing('pista_cierres',  $originalCierre[0]);

		foreach ($nueva_pista['horarios'] as $h) {
			$this->assertDatabaseHas('pista_horarios', array_merge($h, ['pista_id' => $pista->id]));
		}
		foreach ($nueva_pista['cierres'] as $c) {
			$this->assertDatabaseHas('pista_cierres', array_merge($c, ['pista_id' => $pista->id]));
		}
	}

		/**
	 * Test que comprueba errores al editar una pista
	 */
	public function test_errores_edicion_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'nombre' => 'Pista de Prueba',
			'tipo' => 'Césped',
			'duracion_reserva' => 60,
		]);

		$nueva_pista = Pista::factory()->make(['nombre' => null, 'tipo' => null, 'duracion_reserva' => null, 'coste' => null]);

		$response = $this->put(route('pistas.update', $pista->id), $nueva_pista->toArray());

		$response->assertSessionHasErrors('nombre');
		$response->assertSessionHasErrors('tipo');
		$response->assertSessionHasErrors('duracion_reserva');
		$response->assertSessionHasErrors('coste');
		$response->assertStatus(302);
		$response->assertRedirect();
	}

	/**
	 * Test que comprueba no se puede añadir una franja horaria con una diferencia entre apertura y cierre
	 * menor que la duración de la reserva original
	 */
	public function test_duracion_reserva_no_puede_ser_mayor_que_tiempo_entre_apertura_y_cierre_al_editar_franjas_horarios(){
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'nombre' => 'Pista de Prueba',
			'tipo' => 'Tierra',
			'duracion_reserva' => 90,
		]);

		PistaHorario::factory()->create([
			'pista_id'      => $pista->id,
			'dia_semana'    => 1,
			'hora_apertura' => '08:00',
			'hora_cierre'   => '12:00',
    	]);

		$this->assertDatabaseCount('pistas', 1);
		$this->assertDatabaseCount('pista_horarios', 1);

		$datos = [
			'horarios' => [
				[
					'dia_semana'    => 1,
					'hora_apertura' => '10:00',
					'hora_cierre'   => '11:00',
				],
			],
			'cierres' => [],
		];

		$response = $this->put(route('pistas.update', $pista->id), $datos);
		
		$response->assertSessionHasErrors(['horarios.duracion_reserva']);
		$response->assertStatus(302);
		$response->assertRedirect();
		
		$this->assertDatabaseCount('pistas', 1);
		$this->assertDatabaseHas('pista_horarios', [
			'pista_id'      => $pista->id,
			'dia_semana'    => 1,
			'hora_apertura' => '08:00',
			'hora_cierre'   => '12:00',
		]);
		$this->assertDatabaseMissing('pista_horarios', [
			'pista_id'      => $pista->id,
			'dia_semana'    => 1,
			'hora_apertura' => '10:00',
			'hora_cierre'   => '11:00',
		]);
	}

	/**
	 * Test que comprueba no se puede editar la duración de la reserva
	 * si la nueva duración es mayor que la diferencia entre apertura y cierre de algún tramo
	 */
	public function test_duracion_reserva_no_puede_ser_mayor_que_tiempo_entre_apertura_y_cierre_al_editar_duracion_reserva(){
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'nombre' => 'Pista de Prueba',
			'tipo' => 'Tierra',
			'duracion_reserva' => 90,
		]);

		PistaHorario::factory()->create([
			'pista_id'      => $pista->id,
			'dia_semana'    => 1,
			'hora_apertura' => '08:00',
			'hora_cierre'   => '10:00',
    	]);

		$this->assertDatabaseCount('pistas', 1);
		$this->assertDatabaseCount('pista_horarios', 1);

		$datos = [
			'duracion_reserva' => 180,
		];

		$response = $this->put(route('pistas.update', $pista->id), $datos);
		
		$response->assertSessionHasErrors(['horarios.duracion_reserva']);
		$response->assertStatus(302);
		$response->assertRedirect();
		
		$this->assertDatabaseCount('pistas', 1);
		$this->assertDatabaseHas('pista_horarios', [
			'pista_id'      => $pista->id,
			'dia_semana'    => 1,
			'hora_apertura' => '08:00',
			'hora_cierre'   => '10:00',
		]);
		$this->assertDatabaseMissing('pistas', [
			'id' => $pista->id,
			'duracion_reserva' => 180,
		]);
	}

	/**
	 * Test que comprueba que la duración de la reserva no puede ser menor que 1 al editar
	 */
	public function test_duracion_reserva_no_puede_ser_menor_que_1_al_editar()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'nombre' => 'Pista de Prueba',
			'tipo' => 'Césped',
			'duracion_reserva' => 60,
		]);

		$nueva_pista = Pista::factory()->make(['duracion_reserva' => 0]);

		$response = $this->put(route('pistas.update', $pista->id), $nueva_pista->toArray());

		$response->assertSessionHasErrors('duracion_reserva');
		$response->assertStatus(302);
		$response->assertRedirect();
	}

	/**
	 * Test que comprueba que la hora de apertura no puede ser mayor que la de cierre al editar
	 */
	public function test_hora_apertura_no_puede_ser_mayor_que_hora_cierre_editar()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		// Creamos la pista con un horario válido inicial
		$pista = Pista::factory()->create([
			'nombre'           => 'Pista Test',
			'tipo'             => 'Tierra',
			'duracion_reserva' => 60,
		]);

		PistaHorario::factory()->create([
			'pista_id'      => $pista->id,
			'dia_semana'    => 1,
			'hora_apertura' => '08:00',
			'hora_cierre'   => '12:00',
		]);

		// Verificamos que existe ese horario inicial
		$this->assertDatabaseCount('pistas', 1);
		$this->assertDatabaseCount('pista_horarios', 1);

		$datos = [
			'horarios' => [
				[
					'dia_semana'    => 1,
					'hora_apertura' => '10:00',
					'hora_cierre'   => '09:00',
				],
			],
			'cierres' => [],
		];

		$response = $this->put(route('pistas.update', $pista->id), $datos);

		$response->assertStatus(302);
		$response->assertSessionHasErrors(['horarios.0.hora_cierre']);

		// El horario original no debe haberse eliminado
		$this->assertDatabaseCount('pista_horarios', 1);
		$this->assertDatabaseHas('pista_horarios', [
			'pista_id'      => $pista->id,
			'dia_semana'    => 1,
			'hora_apertura' => '08:00',
			'hora_cierre'   => '12:00',
		]);
	}

	/**
	 * Test que comprueba que la hora de apertura no puede ser mayor que la de cierre al editar
	 */
	public function test_hora_apertura_no_puede_ser_igual_que_hora_cierre_editar()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		// Creamos la pista con un horario válido inicial
		$pista = Pista::factory()->create([
			'nombre'           => 'Pista Test',
			'tipo'             => 'Tierra',
			'duracion_reserva' => 60,
		]);

		PistaHorario::factory()->create([
			'pista_id'      => $pista->id,
			'dia_semana'    => 1,
			'hora_apertura' => '08:00',
			'hora_cierre'   => '12:00',
		]);

		// Verificamos que existe ese horario inicial
		$this->assertDatabaseCount('pistas', 1);
		$this->assertDatabaseCount('pista_horarios', 1);

		$datos = [
			'horarios' => [
				[
					'dia_semana'    => 1,
					'hora_apertura' => '10:00',
					'hora_cierre'   => '09:00',
				],
			],
			'cierres' => [],
		];

		$response = $this->put(route('pistas.update', $pista->id), $datos);

		$response->assertStatus(302);
		$response->assertSessionHasErrors(['horarios.0.hora_cierre']);

		// El horario original no debe haberse eliminado
		$this->assertDatabaseCount('pista_horarios', 1);
		$this->assertDatabaseHas('pista_horarios', [
			'pista_id'      => $pista->id,
			'dia_semana'    => 1,
			'hora_apertura' => '08:00',
			'hora_cierre'   => '12:00',
		]);
	}

	/**
	 * Test que comprueba que no se puueden crear dos días de cierre iguales al editar
	 */
	public function test_no_se_pueden_crear_dos_dias_de_cierre_iguales_al_editar(){
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'nombre' => 'Pista de Prueba',
			'tipo' => 'Césped',
			'duracion_reserva' => 60,
		]);
		
		$originalCierre = [
			['pista_id'     => $pista->id,
			'fecha_cierre' => Carbon::today()->addDays(2)->toDateString(),
			'motivo'       => 'Mantenimiento'],
		];

		PistaCierre::factory()->createMany($originalCierre);

		$this->assertDatabaseCount('pistas', 1);
		$this->assertDatabaseCount('pista_cierres', 1);

		$datos = [
			'cierres' => [
				['fecha_cierre' => Carbon::tomorrow()->toDateString(), 'motivo' => 'Mantenimiento'],
				['fecha_cierre' => Carbon::tomorrow()->toDateString(), 'motivo' => 'Evento especial'],
			],
		];

		// Intentamos editar la pista con cierres duplicados
		$response = $this->put(route('pistas.update', $pista->id), $datos);
		
		$response->assertSessionHasErrors(['cierres.0.fecha_cierre' , 'cierres.1.fecha_cierre']);
		$response->assertStatus(302);
		$response->assertRedirect();

		$this->assertDatabaseCount('pista_cierres', 1);
		$this->assertDatabaseHas('pista_cierres', $originalCierre[0]);

		$this->assertDatabaseMissing('pista_cierres', [
			'pista_id'     => $pista->id,
			'fecha_cierre' => Carbon::tomorrow()->toDateString(),
			'motivo'       => 'Mantenimiento',
		]);
		$this->assertDatabaseMissing('pista_cierres', [
			'pista_id'     => $pista->id,
			'fecha_cierre' => Carbon::tomorrow()->toDateString(),
			'motivo'       => 'Evento especial',
		]);
	}

	/**
	 * Test que comprueba que no se puede editar una pista que no existe
	 */
	public function test_no_se_puede_editar_pista_no_existente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$nueva_pista = Pista::factory()->make();

		$response = $this->put(route('pistas.update', 999), $nueva_pista->toArray());

		$response->assertStatus(404);
		$response->assertNotFound();
	}

	/**
	 * Test que comprueba que se puede eliminar una pista
	 */
	public function test_puede_eliminar_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->delete(route('pistas.destroy', $pista->id));

		$response->assertRedirect(route('pistas.index'));
		$this->assertDatabaseMissing('pistas', ['nombre' => $pista->nombre]);
		$response->assertStatus(302);
		$response->assertSessionHasNoErrors();
		$response->assertSessionHas('success', 'Pista eliminada');
	}

	/**
	 * Test que comprueba que se puede eliminar una pista con horarios y cierres
	 */
	public function test_puede_eliminar_pista_con_horarios_y_cierres()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create([
			'nombre' => 'Pista de Prueba',
			'tipo' => 'Césped',
			'duracion_reserva' => 60,
		]);

		PistaHorario::factory()->create([
			'pista_id'      => $pista->id,
			'dia_semana'    => 1,
			'hora_apertura' => '08:00',
			'hora_cierre'   => '12:00',
		]);
		PistaCierre::factory()->create([
			'pista_id'     => $pista->id,
			'fecha_cierre' => Carbon::today()->addDays(2)->toDateString(),
			'motivo'       => 'Mantenimiento',
		]);

		$this->assertDatabaseCount('pistas', 1);
		$this->assertDatabaseCount('pista_horarios', 1);
		$this->assertDatabaseCount('pista_cierres', 1);

		$response = $this->delete(route('pistas.destroy', $pista->id));

		$response->assertRedirect(route('pistas.index'));
		$this->assertDatabaseMissing('pistas', ['nombre' => $pista->nombre]);
		$response->assertStatus(302);
		$response->assertSessionHasNoErrors();
		$response->assertSessionHas('success', 'Pista eliminada');
		$this->assertDatabaseCount('pista_horarios', 0);
		$this->assertDatabaseCount('pista_cierres', 0);
		$this->assertDatabaseCount('pistas', 0);
	}

	/**
	 * Test que comprueba que un usuario sin permiso no puede eliminar una pista
	 */
	public function test_usuario_sin_permiso_no_puede_eliminar_pista()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'cliente']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$response = $this->delete(route('pistas.destroy', $pista->id));

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que no se puede eliminar una pista que no existe
	 */
	public function test_no_se_puede_eliminar_pista_no_existente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$response = $this->delete(route('pistas.destroy', 999));

		$response->assertStatus(404);
		$response->assertNotFound();
	}

	/**
	 * Test que comprueba que al eliminar una pista, no se eliminan las reservas
	 */
	public function test_eliminar_pista_no_elimina_reservas()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create(['role' => 'administrador']);
		$this->actingAs($user);

		$pista = Pista::factory()->create();

		$reservas = Reserva::factory()->count(5)->create(['pista_id' => $pista->id]);

		$response = $this->delete(route('pistas.destroy', $pista->id));

		$response->assertRedirect(route('pistas.index'));
		$response->assertStatus(302);
		$response->assertSessionHasNoErrors();
		$this->assertDatabaseMissing('pistas', ['nombre' => $pista->nombre]);

		foreach ($reservas as $reserva) {
			$this->assertDatabaseHas('reservas', ['id' => $reserva->id]);
		}
	}
}
