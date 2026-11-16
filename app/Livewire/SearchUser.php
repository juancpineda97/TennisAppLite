<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Reserva;
use App\Http\Requests\StoreJugadorRequest;
use App\Models\Jugador;

class SearchUser extends Component
{

	public $search = '';
    public $players = [];
	public $selectedPlayers = [];
	public $errorMessage = '';
	public $tipo_partido = 'individual';
	public $reserva;

	public function mount(Reserva $reserva)
    {
        $this->tipo_partido = $reserva->tipo_partido;
		$this->reserva = $reserva;
    }

	public function updatedSearch()
    {
		$this->errorMessage = '';

        if (strlen($this->search) > 2) {
            $this->players = User::where('name', 'like', '%' . $this->search . '%')->get();
        } else {
            $this->players = [];
        }
    }
	
	public function addPlayer($userId = null)
    {
		$maxPlayers = $this->tipo_partido === 'individual' ? 2 : 4;

		if (count($this->selectedPlayers) >= $maxPlayers) {
            $this->errorMessage = "No puedes añadir más de $maxPlayers jugadores para un partido de " . $this->tipo_partido . ".";
            return;
        }

        if ($userId) {
            $user = User::find($userId);
            if (!collect($this->selectedPlayers)->contains('name', $user->name)) {
                $this->selectedPlayers[] = ['name' => $user->name, 'id' => $user->id ,'email' => $user->email, 'role' => ''];
				$this->errorMessage = '';
			} else {
				$this->errorMessage = 'El jugador ya está seleccionado';
            }
        } else {
            if (!empty($this->search)) {
                if (!collect($this->selectedPlayers)->contains('name', $this->search)) {
                    $this->selectedPlayers[] = ['name' => $this->search, 'id' => null , 'email' => null, 'role' => ''];
					$this->errorMessage = '';
				} else {
					$this->errorMessage = 'El jugador ya está seleccionado';
                }
            }
        }

        $this->search = '';
        $this->players = [];
    }

	public function updatePlayerRole($index, $role)
    {
        $this->selectedPlayers[$index]['role'] = $role;
    }

	public function removePlayer($index)
    {
        unset($this->selectedPlayers[$index]);
        $this->selectedPlayers = array_values($this->selectedPlayers); // Reindexa el array
    }

	public function validatePlayers()
    {
        $localCount = collect($this->selectedPlayers)->where('role', 'local')->count();
        $visitanteCount = collect($this->selectedPlayers)->where('role', 'visitante')->count();
        $maxPlayers = $this->tipo_partido === 'individual' ? 2 : 4;

        if (count($this->selectedPlayers) !== $maxPlayers) {
            $this->errorMessage = "Debe haber exactamente $maxPlayers jugadores en total.";
            return false;
        }

        if ($this->tipo_partido === 'individual') {
            if ($localCount !== 1 || $visitanteCount !== 1) {
                $this->errorMessage = 'Debe haber exactamente un jugador local y un jugador visitante.';
                return false;
            }
        } elseif ($this->tipo_partido === 'dobles') {
            if ($localCount !== 2 || $visitanteCount !== 2) {
                $this->errorMessage = 'Debe haber exactamente dos jugadores locales y dos jugadores visitantes.';
                return false;
            }
        }

        $this->errorMessage = ''; // Limpiar mensaje de error si todo es correcto
        return true;
    }

	public function savePlayers()
    {
        if ($this->validatePlayers()) {
            foreach ($this->selectedPlayers as $player) {
				
				// Preparar los datos a validar
				$data = [
					'reserva_id' => $this->reserva->id,
					'nombre' => $player['name'],
					'email' => $player['email'],
					'es_local' => $player['role'] === 'local',
					'user_id' => $player['id'],
				];

				$request = new StoreJugadorRequest();

				$validated = validator($data, $request->rules())->validate();
	
				Jugador::create($validated);
			}
			$this->selectedPlayers = [];
			return redirect()->route('reservas.addPlayers', $this->reserva)->with('success', 'Jugadores guardados');
        }
    }

    public function render()
    {
        return view('livewire.search-user');
    }
}
