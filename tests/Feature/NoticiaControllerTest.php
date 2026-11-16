<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Noticia;
use App\Models\User;


class NoticiaControllerTest extends TestCase
{
	use RefreshDatabase, WithFaker;

	public function test_muestra_noticias_correctamente()
	{
		$noticias = Noticia::factory()->count(5)->create();

		$response = $this->get(route('noticias.index'));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('noticias.index');

		foreach ($noticias as $noticia) {
			$response->assertSee($noticia->titulo);
		}
	}

	/**
	 * Test que comprueba que un usuario sin permiso no puede ver el botón de crear noticia
	 */
	public function test_usuario_sin_permiso_no_puede_ver_boton_crear_noticia()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'cliente',
		]);

		$this->actingAs($user);

		$response = $this->get(route('noticias.index'));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertDontSee('Crear noticia');
	}

	/**
	 * Test que comprueba que se puede ver una noticia existente
	 */
    public function test_muestra_noticia_existente()
	{
		$noticia = Noticia::factory()->create();

		$response = $this->get(route('noticias.show', $noticia->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('noticias.show');
		$response->assertViewHas('noticia', $noticia);
		$response->assertSee($noticia->titulo);
		$response->assertSee($noticia->texto);
	}

	/**
	 * Test que comprueba que se muestra un error para una noticia no existente
	 */
	public function test_muestra_error_para_noticia_no_existente()
	{
		$response = $this->get(route('noticias.show', 999));
		$response->assertStatus(404);
		$response->assertNotFound();
	}

	/**
	 * Test que comprueba que el administrador creador de la noticia puede ver los botones de editar y eliminar
	 */
	public function test_usuario_con_permiso_puede_ver_botones_editar_y_eliminar()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'administrador',
		]);

		$noticia = Noticia::factory()->create([
			'user_id' => $user->id,
		]);
		
		$this->actingAs($user);

		$response = $this->get(route('noticias.show', $noticia->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertSee('Editar');
		$response->assertSee('Eliminar');
	}

	/**
	 * Test que comprueba que el administrador no creador de la noticia no puede ver los botones de editar y eliminar
	 */
	public function test_usuario_con_permiso_no_puede_ver_botones_editar_y_eliminar_noticia_ajena()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'administrador',
		]);

		$user2 = User::factory()->create([
			'role' => 'administrador',
		]);

		$noticia = Noticia::factory()->create([
			'user_id' => $user2->id,
		]);
		
		$this->actingAs($user);

		$response = $this->get(route('noticias.show', $noticia->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertDontSee('Editar');
		$response->assertDontSee('Eliminar');
	}

	/**
	 * Test que comprueba que un usuario sin permiso no puede ver los botones de editar y eliminar
	 */
	public function test_usuario_sin_permiso_no_ve_botones_editar_y_eliminar()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'cliente',
		]);

		$noticia = Noticia::factory()->create();

		$this->actingAs($user);

		$response = $this->get(route('noticias.show', $noticia->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertDontSee('Editar');
		$response->assertDontSee('Eliminar');
	}

	/**
	 * Test que comprueba que se elimina una noticia existente
	 */
	public function test_puede_eliminar_noticia_existente()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'administrador', 
		]);

		$noticia = Noticia::factory()->create(['user_id' => $user->id]);

		$this->actingAs($user);

		$response = $this->delete(route('noticias.destroy', $noticia->id));

		$this->assertDatabaseMissing('noticias', ['id' => $noticia->id]);

		$response->assertStatus(302);
		$response->assertSessionHasNoErrors();
		$response->assertRedirect(route('noticias.index'));
		$response->assertSessionHas('success', 'Noticia eliminada');
	}

	/**
	 * Test que comprueba que un usuario sin permiso no puede eliminar una noticia
	 */
	public function test_usuario_sin_permiso_no_puede_eliminar_noticia()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'cliente',
		]);

		$noticia = Noticia::factory()->create();

		$this->actingAs($user);

		$response = $this->delete(route('noticias.destroy', $noticia->id));

		$this->assertDatabaseHas('noticias', ['id' => $noticia->id]);

		$response->assertStatus(403);
		$response->assertForbidden();

	}

	/**
	 * Test que comprueba que un usuario no creador de la noticia no puede eliminarla
	 */
	public function test_usuario_no_creador_no_puede_eliminar_noticia()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'administrador',
		]);

		$user2 = User::factory()->create([
			'role' => 'administrador',
		]);

		$noticia = Noticia::factory()->create([
			'user_id' => $user2->id,
		]);

		$this->actingAs($user);

		$response = $this->delete(route('noticias.destroy', $noticia->id));

		$this->assertDatabaseHas('noticias', ['id' => $noticia->id]);

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que se puede ver el formulario de creación de noticia
	 */
	public function test_puede_ver_formulario_creacion_noticia()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'administrador',
		]);

		$this->actingAs($user);

		$response = $this->get(route('noticias.create'));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('noticias.create');
	}

	/**
	 * Test que comprueba que un usuario sin permiso no puede ver el formulario de creación de noticia
	 */
	public function test_usuario_sin_permiso_no_puede_ver_formulario_creacion_noticia()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'cliente',
		]);

		$this->actingAs($user);

		$response = $this->get(route('noticias.create'));

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que se puede crear una noticia
	 */
	public function test_puede_crear_noticia()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'administrador',
		]);

		$this->actingAs($user);

		$noticia = Noticia::factory()->make();

		$response = $this->post(route('noticias.store'), $noticia->toArray());

		$this->assertDatabaseHas('noticias', ['titulo' => $noticia->titulo]);

		$response->assertRedirect(route('noticias.index'));
		$response->assertSessionHasNoErrors();
		$response->assertStatus(302);
		$response->assertSessionHas('success', 'Noticia creada');
	}

	/**
	 * Test que comprueba que un usuario sin permiso no puede crear una noticia
	 */
	public function test_usuario_sin_permiso_no_puede_crear_noticia()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'cliente',
		]);

		$this->actingAs($user);

		$noticia = Noticia::factory()->make();

		$response = $this->post(route('noticias.store'), $noticia->toArray());

		$this->assertDatabaseMissing('noticias', ['titulo' => $noticia->titulo]);

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que se puede ver el formulario de edición de noticia
	 */
	public function test_puede_ver_formulario_edicion_noticia()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'administrador',
		]);

		$noticia = Noticia::factory()->create();

		$this->actingAs($user);

		$response = $this->get(route('noticias.edit', $noticia->id));

		$response->assertStatus(200);
		$response->assertSessionHasNoErrors();
		$response->assertViewIs('noticias.edit');
		$response->assertViewHas('noticia', $noticia);
	}

	/**
	 * Test que comprueba que un usuario sin permiso no puede ver el formulario de edición de noticia
	 */
	public function test_usuario_sin_permiso_no_puede_ver_formulario_edicion_noticia()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'cliente',
		]);

		$noticia = Noticia::factory()->create();

		$this->actingAs($user);

		$response = $this->get(route('noticias.edit', $noticia->id));

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que se puede editar una noticia
	 */
	public function test_puede_editar_noticia()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'administrador',
		]);

		$noticia = Noticia::factory()->create();

		$this->actingAs($user);

		$noticia->titulo = 'Nuevo título';

		$response = $this->put(route('noticias.update', $noticia->id), $noticia->toArray());

		$this->assertDatabaseHas('noticias', ['titulo' => 'Nuevo título']);

		$response->assertRedirect(route('noticias.show', $noticia->id));
		$response->assertSessionHasNoErrors();
		$response->assertStatus(302);
		$response->assertSessionHas('success', 'Noticia actualizada');
	}

	/**
	 * Test que comprueba que un usuario sin permiso no puede editar una noticia
	 */
	public function test_usuario_sin_permiso_no_puede_editar_noticia()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'cliente',
		]);

		$noticia = Noticia::factory()->create();

		$this->actingAs($user);

		$noticia->titulo = 'Nuevo título';

		$response = $this->put(route('noticias.update', $noticia->id), $noticia->toArray());

		$this->assertDatabaseMissing('noticias', ['titulo' => 'Nuevo título']);

		$response->assertStatus(403);
		$response->assertForbidden();
	}

	/**
	 * Test que comprueba que un usuario no creador de la noticia no puede editarla
	 */
	public function test_usuario_no_creador_no_puede_editar_noticia()
	{
		/** @var \App\Models\User $user */
		$user = User::factory()->create([
			'role' => 'administrador',
		]);

		$user2 = User::factory()->create([
			'role' => 'administrador',
		]);

		$noticia = Noticia::factory()->create([
			'user_id' => $user2->id,
		]);

		$this->actingAs($user);

		$noticia->titulo = 'Nuevo título';

		$response = $this->put(route('noticias.update', $noticia->id), $noticia->toArray());

		$this->assertDatabaseMissing('noticias', ['titulo' => 'Nuevo título']);

		$response->assertStatus(403);
		$response->assertForbidden();
	}

}