<?php

namespace Tests\Feature\Livewire;

use App\Livewire\AddSets;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;
use App\Models\User;
use App\Models\Pista;
use App\Models\Reserva;
use App\Models\Set;

class AddSetsTest extends TestCase
{
    use RefreshDatabase, WithFaker;
    
    /**
     * Test que comprueba que el componente se renderiza correctamente
     */
    public function test_add_sets_se_renderiza_correctamente()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);

        $pista = Pista::factory()->create();

        $reserva = Reserva::factory()->create([
            'pista_id' => $pista->id,
            'tipo_partido' => 'individual',
            'user_id' => $user1->id,
        ]);
        
        Livewire::test(AddSets::class, ['reserva' => $reserva])
            ->assertSee('Añadir Set')
            ->assertSee('Guardar Sets');
        
    }

    /**
     * Test que comprueba que se cargan los sets existentes
     */
    public function test_se_cargan_los_sets_existentes()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);

        $pista = Pista::factory()->create();

        $reserva = Reserva::factory()->create([
            'pista_id' => $pista->id,
            'tipo_partido' => 'individual',
            'user_id' => $user1->id,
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
            'resultado_local' => 6,
            'resultado_visitante' => 4,
        ]);

        Livewire::test(AddSets::class, ['reserva' => $reserva])
            ->assertSet('sets', [
                ['set_numero' => 1, 'resultado_local' => 6, 'resultado_visitante' => 4],
                ['set_numero' => 2, 'resultado_local' => 6, 'resultado_visitante' => 4],
            ]);
    }

    /**
     * Test que comprueba que se añade un set correctamente
     */
    public function test_se_anade_un_set_correctamente()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);

        $pista = Pista::factory()->create();

        $reserva = Reserva::factory()->create([
            'pista_id' => $pista->id,
            'tipo_partido' => 'individual',
            'user_id' => $user1->id,
        ]);

        Livewire::test(AddSets::class, ['reserva' => $reserva])
            ->call('addSet')
            ->assertSet('sets', [
                ['set_numero' => 1, 'resultado_local' => '', 'resultado_visitante' => ''],
            ]);
    }

    /**
     * Test que comprueba que se elimina un set correctamente
     */
    public function test_se_elimina_un_set_correctamente()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);

        $pista = Pista::factory()->create();

        $reserva = Reserva::factory()->create([
            'pista_id' => $pista->id,
            'tipo_partido' => 'individual',
            'user_id' => $user1->id,
        ]);

        Set::factory()->create([
            'reserva_id' => $reserva->id,
            'set_numero' => 1,
            'resultado_local' => 6,
            'resultado_visitante' => 4,
        ]);

        Set::factory()->create([
            'reserva_id' => $reserva->id,
            'set_numero' => 2,
            'resultado_local' => 6,
            'resultado_visitante' => 4,
        ]);

        Livewire::test(AddSets::class, ['reserva' => $reserva])
            ->call('removeSet', 0)
            ->assertSet('sets', [
                ['set_numero' => 2, 'resultado_local' => 6, 'resultado_visitante' => 4],
            ]);
    }

    /**
     * Test que comprueba que se guardan los sets correctamente
     */
    public function test_se_guardan_los_sets_correctamente()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);

        $pista = Pista::factory()->create();

        $reserva = Reserva::factory()->create([
            'pista_id' => $pista->id,
            'tipo_partido' => 'individual',
            'user_id' => $user1->id,
        ]);

        Livewire::test(AddSets::class, ['reserva' => $reserva])
            ->set('sets', [
                ['set_numero' => 1, 'resultado_local' => 6, 'resultado_visitante' => 4],
                ['set_numero' => 2, 'resultado_local' => 6, 'resultado_visitante' => 4],
            ])
            ->call('saveSets');

        $this->assertDatabaseHas('sets', [
            'reserva_id' => $reserva->id,
            'set_numero' => 1,
            'resultado_local' => 6,
            'resultado_visitante' => 4,
        ]);

        $this->assertDatabaseHas('sets', [
            'reserva_id' => $reserva->id,
            'set_numero' => 2,
            'resultado_local' => 6,
            'resultado_visitante' => 4,
        ]);
    }

    /**
     * Test que comprueba que se eliminan los sets existentes antes de guardar los nuevos
     */
    public function test_se_eliminan_los_sets_existentes_antes_de_guardar_los_nuevos()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);

        $pista = Pista::factory()->create();

        $reserva = Reserva::factory()->create([
            'pista_id' => $pista->id,
            'tipo_partido' => 'individual',
            'user_id' => $user1->id,
        ]);

        Set::factory()->create([
            'reserva_id' => $reserva->id,
            'set_numero' => 1,
            'resultado_local' => 6,
            'resultado_visitante' => 4,
        ]);

        Set::factory()->create([
            'reserva_id' => $reserva->id,
            'set_numero' => 2,
            'resultado_local' => 6,
            'resultado_visitante' => 4,
        ]);

        Livewire::test(AddSets::class, ['reserva' => $reserva])
            ->set('sets', [
                ['set_numero' => 1, 'resultado_local' => 6, 'resultado_visitante' => 4],
                ['set_numero' => 2, 'resultado_local' => 6, 'resultado_visitante' => 4],
            ])
            ->call('saveSets');

        $this->assertDatabaseCount('sets', 2);
    }

    /**
     * Test que comprueba que se redirige a la vista de reservas al guardar los sets
     */
    public function test_se_redirige_a_la_vista_de_reservas_al_guardar_los_sets()
    {
        $user1 = User::factory()->create(['name' => 'John Doe']);

        $pista = Pista::factory()->create();

        $reserva = Reserva::factory()->create([
            'pista_id' => $pista->id,
            'tipo_partido' => 'individual',
            'user_id' => $user1->id,
        ]);

        Livewire::test(AddSets::class, ['reserva' => $reserva])
            ->set('sets', [
                ['set_numero' => 1, 'resultado_local' => 6, 'resultado_visitante' => 4],
                ['set_numero' => 2, 'resultado_local' => 6, 'resultado_visitante' => 4],
            ])
            ->call('saveSets')
            ->assertRedirect(route('reservas.show', $reserva));
    }
}
