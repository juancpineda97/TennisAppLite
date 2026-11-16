<?php

namespace Tests\Feature\Livewire;

use App\Livewire\SearchUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;
use App\Models\User;
use App\Models\Reserva;
use App\Models\Pista;

class SearchUserTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Test que comprueba que el componente se renderiza correctamente
     */
    public function test_search_user_se_renderiza_correctamente()
    {
        $user = User::factory()->create();
        $pista = Pista::factory()->create();
        $reserva = Reserva::factory()->create([
            'user_id' => $user->id,
            'pista_id' => $pista->id,
        ]);

        Livewire::test(SearchUser::class, ['reserva' => $reserva])
            ->assertSee('Buscar usuario');
    }

    /**
     * Test que comprueba la busqueda de usuarios
     */
    public function test_busqueda_devuelve_usuarios_correctos()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);
        $user3 = User::factory()->create(['name' => 'Random Name']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id])])
            ->set('search', 'Doe')
            ->assertSee($user1->name)
            ->assertSee($user2->name)
            ->assertDontSee($user3->name);
    }

    /**
     * Test que comprueba la busqueda de usuarios sin resultados
     */
    public function test_busqueda_devuelve_usuarios_sin_resultados()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);
        $user3 = User::factory()->create(['name' => 'Random Name']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id])])
            ->set('search', 'No existe')
            ->assertDontSee($user1->name)
            ->assertDontSee($user2->name)
            ->assertDontSee($user3->name);
    }

    /**
     * Test que comprueba que se puede añadir un usuario
     */
    public function test_se_puede_seleccionar_un_usuario()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);
        $user3 = User::factory()->create(['name' => 'Random Name']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id])])
            ->set('search', 'Doe')
            ->call('addPlayer', $user2->id)
            ->assertSee($user2->name)
            ->assertDontSee($user3->name);
    }

    /**
     * Test que comprueba que no se puede añadir más de 2 jugadores para un partido individual
     */
    public function test_no_se_puede_anadir_mas_de_2_jugadores_para_un_partido_individual()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);
        $user3 = User::factory()->create(['name' => 'Random Name']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id, 'tipo_partido' => 'individual'])])
            ->set('search', 'Doe')
            ->call('addPlayer', $user1->id)
            ->call('addPlayer', $user2->id)
            ->call('addPlayer', $user3->id)
            ->assertSee('No puedes añadir más de 2 jugadores para un partido de individual.');
    }

    /**
     * Test que comprueba que no se puede añadir más de 4 jugadores para un partido dobles
     */
    public function test_no_se_puede_anadir_mas_de_4_jugadores_para_un_partido_dobles()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);
        $user3 = User::factory()->create(['name' => 'Random Name']);
        $user4 = User::factory()->create(['name' => 'Random Name 2']);
        $user5 = User::factory()->create(['name' => 'Random Name 3']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id, 'tipo_partido' => 'dobles'])])
            ->set('search', 'Doe')
            ->call('addPlayer', $user1->id)
            ->call('addPlayer', $user2->id)
            ->call('addPlayer', $user3->id)
            ->call('addPlayer', $user4->id)
            ->call('addPlayer', $user5->id)
            ->assertSee('No puedes añadir más de 4 jugadores para un partido de dobles.');
    }

    /**
     * Test que comprueba que no se puede añadir un jugador que ya está seleccionado
     */
    public function test_no_se_puede_anadir_un_jugador_que_ya_esta_seleccionado()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);
        $user3 = User::factory()->create(['name' => 'Random Name']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id])])
            ->set('search', 'Doe')
            ->call('addPlayer', $user1->id)
            ->call('addPlayer', $user1->id)
            ->assertSee('El jugador ya está seleccionado');
    }

    /**
     * Test que comprueba que se puede asignar un rol a un jugador
     */
    public function test_se_puede_asignar_un_rol_a_un_jugador()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);
        $user3 = User::factory()->create(['name' => 'Random Name']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id])])
            ->set('search', 'Doe')
            ->call('addPlayer', $user1->id)
            ->call('updatePlayerRole', 0, 'local')
            ->assertSee('Local');
    }

    /**
     * Test que comprueba que se puede eliminar de la selección un jugador
     */
    public function test_se_puede_eliminar_un_jugador_de_la_seleccion()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);
        $user3 = User::factory()->create(['name' => 'Random Name']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id])])
            ->set('search', 'Doe')
            ->call('addPlayer', $user1->id)
            ->call('addPlayer', $user2->id)
            ->call('updatePlayerRole', 0, 'local')
            ->call('updatePlayerRole', 1, 'visitante')
            ->call('removePlayer', 1)
            ->assertDontSee($user2->name);
    }

    /**
     * Test que comprueba que en un partido de individuales debe haber exactamente 1 jugador local y 1 visitante
     */
    public function test_en_partido_individual_debe_haber_exactamente_1_jugador_local_y_1_visitante()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);
        $user3 = User::factory()->create(['name' => 'Random Name']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id, 'tipo_partido' => 'individual'])])
            ->set('search', 'Doe')
            ->call('addPlayer', $user1->id)
            ->call('addPlayer', $user2->id)
            ->call('updatePlayerRole', 0, 'local')
            ->call('updatePlayerRole', 1, 'local')
            ->call('validatePlayers')
            ->assertSee('Debe haber exactamente un jugador local y un jugador visitante.');
    }

    /**
     * Test que comprueba que en un partido de dobles debe haber exactamente 2 jugadores locales y 2 visitantes
     */
    public function test_en_partido_dobles_debe_haber_exactamente_2_jugadores_locales_y_2_visitantes()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);
        $user3 = User::factory()->create(['name' => 'Random Name']);
        $user4 = User::factory()->create(['name' => 'Random Name 2']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id, 'tipo_partido' => 'dobles'])])
            ->set('search', 'Doe')
            ->call('addPlayer', $user1->id)
            ->call('addPlayer', $user2->id)
            ->call('addPlayer', $user3->id)
            ->call('addPlayer', $user4->id)
            ->call('updatePlayerRole', 0, 'local')
            ->call('updatePlayerRole', 1, 'local')
            ->call('updatePlayerRole', 2, 'visitante')
            ->call('updatePlayerRole', 3, 'local')
            ->call('validatePlayers')
            ->assertSee('Debe haber exactamente dos jugadores locales y dos jugadores visitantes.');
    }

    /**
     * Test que comprueba que en un partido de individuales debe haber exactamente 2 jugadores
     */
    public function test_en_partido_individual_debe_haber_exactamente_2_jugadores()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);
        $user3 = User::factory()->create(['name' => 'Random Name']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id, 'tipo_partido' => 'individual'])])
            ->set('search', 'Doe')
            ->call('addPlayer', $user1->id)
            ->call('validatePlayers')
            ->assertSee('Debe haber exactamente 2 jugadores en total.');
    }

    /**
     * Test que comprueba que en un partido de dobles debe haber exactamente 4 jugadores
     */
    public function test_en_partido_dobles_debe_haber_exactamente_4_jugadores()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);
        $user3 = User::factory()->create(['name' => 'Random Name']);
        $user4 = User::factory()->create(['name' => 'Random Name 2']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id, 'tipo_partido' => 'dobles'])])
            ->set('search', 'Doe')
            ->call('addPlayer', $user1->id)
            ->call('addPlayer', $user2->id)
            ->call('addPlayer', $user3->id)
            ->call('validatePlayers')
            ->assertSee('Debe haber exactamente 4 jugadores en total.');
    }

    /**
     * Test que comprueba que se puede guardar un jugador
     */
    public function test_se_puede_guardar_un_jugador()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id, 'tipo_partido' => 'individual'])])
            ->set('search', 'Doe')
            ->call('addPlayer', $user1->id)
            ->call('addPlayer', $user2->id)
            ->call('updatePlayerRole', 0, 'local')
            ->call('updatePlayerRole', 1, 'visitante')
            ->call('savePlayers');
        
        $this->assertDatabaseHas('jugadores', [
            'nombre' => 'John Doe',
            'user_id' => $user1->id,
            'es_local' => 1
        ]);

        $this->assertDatabaseHas('jugadores', [
            'nombre' => 'Jane Doe',
            'user_id' => $user2->id,
            'es_local' => 0
        ]);

    }

    /**
     * Test que comprueba que no se puede guardar un jugador si no se han seleccionado jugadores
     */
    public function test_no_se_puede_guardar_un_jugador_si_no_se_han_seleccionado_jugadores()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);

        $pista = Pista::factory()->create();

        Livewire::test('search-user', ['reserva' => Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id, 'tipo_partido' => 'individual'])])
            ->call('savePlayers')
            ->assertSee('Debe haber exactamente 2 jugadores en total.');
    }

    /**
     * Test que comprueba que se redirige al usuario a la página de reservas al guardar los jugadores
     */
    public function test_se_redirige_al_usuario_a_la_pagina_de_reservas_al_guardar_los_jugadores()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);
        $user2 = User::factory()->create(['name' => 'Jane Doe']);

        $pista = Pista::factory()->create();

        $reserva = Reserva::factory()->create(['user_id' => $user1->id, 'pista_id' => $pista->id, 'tipo_partido' => 'individual']);

        Livewire::test('search-user', ['reserva' => $reserva])
            ->set('search', 'Doe')
            ->call('addPlayer', $user1->id)
            ->call('addPlayer', $user2->id)
            ->call('updatePlayerRole', 0, 'local')
            ->call('updatePlayerRole', 1, 'visitante')
            ->call('savePlayers')
            ->assertRedirect(route('reservas.addPlayers', $reserva))
            ->assertSessionHas('success', 'Jugadores guardados');
    }

}
