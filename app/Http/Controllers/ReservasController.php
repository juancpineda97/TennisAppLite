<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Http\Requests\SearchReservaRequest;
use App\Http\Requests\StoreReservaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pista;
use Carbon\Carbon;
use App\Models\TorneoPartido;
use App\Models\Jugador;
use App\Models\User;

class ReservasController extends Controller
{
    /**
     * Listar reservas de un usuario
     */
    public function index()
    {
        $reservas = Reserva::where('user_id', Auth::id())
        ->orderBy('fecha_reserva', 'desc')
        ->orderBy('hora_inicio', 'asc')
        ->paginate(10);

        return view('reservas.index', compact('reservas'));
    }

	/**
	 * Vista para buscar reservas (solo muestra la vista)
	 */
	public function showSearchForm()
    {
        return view('reservas.search');
    }


    /**
     * Vista para buscar una reserva (validación de fecha)
     */
    public function search(SearchReservaRequest $request)
    {
        // Aquí ya tienes la fecha validada
        $fecha = $request->validated()['fecha_reserva'];

        // Hidden fields de torneo (si vienen)
        $hidden = $request->only([
          'torneo_id', 'partido_id',
          'participante_local_id',
          'participante_visitante_id',
        ]);

        // Preparar la respuesta
        if (Carbon::parse($fecha)->isBefore(Carbon::today())) {
            $disponibilidades       = [];
            $hayReservasDisponibles = false;
        } else {
            $disponibilidades       = [];
            $hayReservasDisponibles = false;
            foreach (Pista::all() as $pista) {
                $d = $pista->getDisponibilidades($fecha);
                $disponibilidades[] = [
                    'pista'    => $pista,
                    'horarios' => $d['horarios'],
                ];
                if ($d['hayReservasDisponibles']) {
                    $hayReservasDisponibles = true;
                }
            }
        }

        // Renderiza la misma vista que el GET,
        // pero esta vez con las variables de resultado
        return view('reservas.search', array_merge($hidden, [
            'fecha'                  => $fecha,
            'fecha_formato_esp'      => Carbon::parse($fecha)->format('d/m/Y'),
            'disponibilidades'       => $disponibilidades,
            'hayReservasDisponibles' => $hayReservasDisponibles,
        ]));
    }

    /**
     * Guarda una reserva
     */
    public function store(StoreReservaRequest $request)
    {
		// Si se ha pasado un torneo, se añade el id del torneo a la reserva
		if ($request->filled('torneo_id')) {
			
			$datos = $request->validated();
            $datos['tipo_partido'] = 'individual';
            $reserva = Reserva::create($datos);

			TorneoPartido::where('id', $request->input('partido_id'))
             ->update(['reserva_id' => $reserva->id]);
			
			 // Añadir jugadores a la tabala de jugadores de la reserva
			$localId   = $request->input('participante_local_id');
            $visitId   = $request->input('participante_visitante_id');

			if ($localId) {
                $userLocal = User::find($localId);
                Jugador::create([
                    'reserva_id' => $reserva->id,
                    'user_id'    => $userLocal->id,
                    'nombre'     => $userLocal->name,
                    'email'      => $userLocal->email,
                    'es_local'   => true,
                ]);
            }

            if ($visitId) {
                $userVisita = User::find($visitId);
                Jugador::create([
                    'reserva_id' => $reserva->id,
                    'user_id'    => $userVisita->id,
                    'nombre'     => $userVisita->name,
                    'email'      => $userVisita->email,
                    'es_local'   => false,
                ]);
            }

			return redirect()->route('torneos.show', $request->input('torneo_id'))->with('success', 'Reserva realizada correctamente para el torneo.');
        }
		else {
			$reserva = Reserva::create($request->validated());
			return redirect()->route('reservas.show', $reserva)->with('success', 'Reserva realizada correctamente.');
		}
    }

    /**
     * Muestra una reserva
     */
    public function show(Reserva $reserva)
    {
        return view('reservas.show', compact('reserva'));
    }

    /**
     * Elimina una reserva
     */
    public function cancel(Reserva $reserva)
    {
		$reserva->update(['cancelada' => true]);
		
		if ($reserva->torneoPartido){
			return redirect()->route('torneos.show', $reserva->torneoPartido->torneo_id)
				->with('success', 'Reserva cancelada correctamente. El torneo ha sido actualizado.');
		}
		else {
			return redirect()->route('reservas.index')->with('success', 'Reserva cancelada correctamente.');
		}
    }

	/**
	 * Vista para añadir jugadores a una reserva
	 */
	public function addPlayers(Reserva $reserva)
	{
		if (is_null($reserva->tipo_partido)) {
			$reserva->tipo_partido = 'individual';
			$reserva->save();
		}
		return view('reservas.add_players', compact('reserva'));
	}

	/**
	 * Añadir tipo de partido a una reserva
	 */
	public function setTipoPartido(Request $request, Reserva $reserva)
	{
		$reserva->update(['tipo_partido' => $request->input('tipo_partido')]);

		return redirect()->route('reservas.addPlayers', $reserva)->with('success', 'Tipo de partido cambiado a ' . $reserva->tipo_partido);
	}

	/**
	 * Elimina los jugadores de una reserva
	 */
	public function eliminarJugadores(Reserva $reserva)
	{
		$reserva->jugadores()->delete();

		return redirect()->route('reservas.addPlayers', $reserva)->with('success', 'Jugadores eliminados correctamente. Ahora puedes volver a añadirlos');
	}
}
