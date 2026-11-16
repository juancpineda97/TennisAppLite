<?php

namespace App\Livewire;

use App\Http\Requests\StoreSetRequest;
use Livewire\Component;
use App\Models\Set;
use App\Models\Reserva;

class AddSets extends Component
{
    public $reserva;
    public $sets = [];

    public function mount(Reserva $reserva)
    {
        $this->reserva = $reserva;
        
        // Si ya existen sets para la reserva, los cargamos
        $existingSets = Set::where('reserva_id', $reserva->id)->get();
        foreach ($existingSets as $set) {
            $this->sets[] = [
                'set_numero' => $set->set_numero,
                'resultado_local' => $set->resultado_local,
                'resultado_visitante' => $set->resultado_visitante,
            ];
        }
    }

    public function addSet()
    {
        $this->sets[] = [
            'set_numero' => count($this->sets) + 1,
            'resultado_local' => '',
            'resultado_visitante' => '',
        ];
    }

    public function removeSet($index)
    {
        unset($this->sets[$index]);
        $this->sets = array_values($this->sets);
    }

    public function saveSets()
    {
        // Borrar los sets existentes para evitar duplicados
        Set::where('reserva_id', $this->reserva->id)->delete();

        // Guardar los sets nuevos
        foreach ($this->sets as $index => $set) {
			// Preparar los datos a validar
			$data = [
				'reserva_id' => $this->reserva->id,
				'set_numero' => $index + 1,
				'resultado_local' => $set['resultado_local'],
                'resultado_visitante' => $set['resultado_visitante'],
			];

			$request = new StoreSetRequest();
			$validated = validator($data, $request->rules())->validate();
			Set::create($validated);
		}
        return redirect()->route('reservas.show', $this->reserva)->with('success', 'Sets guardados');
    }

    public function render()
    {
        return view('livewire.add-sets');
    }
}
