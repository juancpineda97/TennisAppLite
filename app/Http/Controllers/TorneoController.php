<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Torneo;
use App\Models\TorneoPartido;
use App\Http\Requests\StoreTorneoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use App\Models\TorneoJugador;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

class TorneoController extends Controller
{

    /**
     * Mostrar la lista de torneos.
     * @return View
     */
    public function index() : View
    {
        $torneos = Torneo::orderBy('created_at', 'desc')->paginate(10);
        return view('torneos.index', compact('torneos'));
    }

    /**
     * Mostrar el formulario para crear un torneo nuevo.
	 * 
	 * @return View
     */
    public function create() : View
    {
        return view('torneos.create');
    }

	/**
     * Guardar un nuevo torneo en BDD usando StoreTorneoRequest.
     * Empareja aleatoriamente los IDs de jugadores entre sí en parejas de a dos
     * y crea un TorneoPartido sin reserva
	 * 
	 * @param StoreTorneoRequest $request
	 * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreTorneoRequest $request) : \Illuminate\Http\RedirectResponse
    {
        $data = $request->validated();

        // Crear el torneo
        $torneo = Torneo::create([
            'nombre' => $data['nombre'],
            'creador_id' => Auth::id(),
        ]);

		// Inscribir los jugadores en el torneo
		$torneo->jugadores_torneo()->sync($data['jugadores_torneo']);

        $participantes = TorneoJugador::where('torneo_id', $torneo->id)
                    ->inRandomOrder()
                    ->pluck('id') // obtengo el id del pivote (torneo_jugador.id)
                    ->all();

        // Barajar los IDs y emparejar de a dos.
        $lista = collect($participantes)->shuffle()->all();

		// Si el número es impar, descartamos el último
        if (count($lista) % 2 !== 0) {
            array_pop($lista);
        }

        // Por cada par creamos un TorneoPartido con reserva_id = null
        for ($i = 0; $i < count($lista); $i += 2) {
            TorneoPartido::create([
                'torneo_id' => $torneo->id,
                'reserva_id' => null,
                'participante_a_id' => $lista[$i],
                'participante_b_id' => $lista[$i + 1],
            ]);
        }
        
		return redirect()
            ->route('torneos.show', $torneo->id)
            ->with('success', 'Torneo creado y jugadores emparejados correctamente.');
    }

	/**
	 * Mostrar un torneo específico.
	 * 
	 * @param Torneo $torneo
	 * @return View
	 */

	public function show(Torneo $torneo)
    {
        $torneo->load([
            'creador',
            'jugadores_torneo',
            'partidos.reserva.jugadores',
        ]);

		// Agrupar partidos por ronda
		$gruposPorRonda = $torneo->partidos->groupBy('ronda')->sortKeys();

		// Última ronda y comprobación de que todos la hayan jugado
		$ultimaRonda = $gruposPorRonda->keys()->max();
		$partidosUltima = $gruposPorRonda->get($ultimaRonda, collect());
		$todosJugados = $partidosUltima->every(fn($p) => $p->reserva && $p->reserva->calcularGanador() !== null && $p->reserva->calcularGanador() !== 'empate');


        return view('torneos.show', compact('torneo', 'gruposPorRonda', 'ultimaRonda', 'todosJugados'));
    }

	/**
     * Genera los partidos de la siguiente ronda para un torneo,
     * emparejando a los ganadores de la ronda anterior.
     */
    public function proximaRonda(Torneo $torneo)
	{
        // 1) Encuentra la última ronda existente
        $ultimaRonda = $torneo->partidos()->max('ronda');

        // 2) Saca todos los partidos de esa ronda
        $partidos = $torneo->partidos()
                          ->where('ronda', $ultimaRonda)
                          ->with(['participanteA', 'participanteB', 'reserva'])
                          ->get();

        // 3) Extrae los IDs de los vencedores
        $ganadores = $partidos->map(function($p) {
            $estado = $p->reserva?->calcularGanador();
            return match($estado) {
                'local'     => $p->participanteA->id,
                'visitante' => $p->participanteB->id,
                default     => null, // empate o sin resultado
            };
        })->filter()->values();

        if ($ganadores->count() < 2) {
            return back()->with('error',
                'No hay suficientes ganadores para generar la siguiente ronda.'
            );
        }

        // 4) Si hay un número impar, descartamos el último
        if ($ganadores->count() % 2 !== 0) {
            $ganadores->pop();
        }

        // 5) Barajar para sorteo (si lo deseas)
        $ganadores = $ganadores->shuffle();

        $nuevaRonda = $ultimaRonda + 1;

        // 6) Crear los nuevos partidos en bloque
        DB::transaction(function() use($torneo, $ganadores, $nuevaRonda) {
            $data = [];
            for ($i = 0; $i < $ganadores->count(); $i += 2) {
                $data[] = [
                    'torneo_id'           => $torneo->id,
                    'participante_a_id'    => $ganadores[$i],
                    'participante_b_id'    => $ganadores[$i+1],
                    'ronda'               => $nuevaRonda,
                    'reserva_id'          => null,
					'created_at'         => now(),
					'updated_at'         => now(),
                ];
            }
            TorneoPartido::insert($data);
        });

        return back()->with('success',
            "Ronda {$nuevaRonda} generada correctamente."
        );
    }

    /**
     * Eliminar un torneo.
     * 
     * @param Torneo $torneo
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Torneo $torneo)
    {
        $torneo->delete();

        return redirect()
            ->route('torneos.index')
            ->with('success', 'Torneo eliminado correctamente.');
    }
}
