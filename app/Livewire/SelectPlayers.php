<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;

class SelectPlayers extends Component
{

	public $search = '';
    public $players = [];
	public $selectedPlayers = [];
	public $errorMessage = '';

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
        if ($userId) {
            $user = User::find($userId);
            if (!collect($this->selectedPlayers)->contains('name', $user->name)) {
                $this->selectedPlayers[] = ['name' => $user->name, 'id' => $user->id ,'email' => $user->email, 'role' => ''];
				$this->errorMessage = '';
			} else {
				$this->errorMessage = 'El jugador ya está seleccionado';
            }
        } else {
            $this->errorMessage = 'Por favor, selecciona un jugador de la lista';
        }

        $this->search = '';
        $this->players = [];
    }

	public function removePlayer($index)
    {
        unset($this->selectedPlayers[$index]);
        $this->selectedPlayers = array_values($this->selectedPlayers);
    }

    public function render()
    {
        return view('livewire.select-players');
    }
}
