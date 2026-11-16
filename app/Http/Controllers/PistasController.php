<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePistaRequest;
use App\Http\Requests\UpdatePistaRequest;
use App\Models\Pista;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PistasController extends Controller
{
    /**
     * Listar pistas
     *
     * @return View
     */
    public function index(): View
    {
        $pistas = Pista::with(['horarios','cierres'])->paginate(10);
    	return view('pistas.index', compact('pistas'));
    }

    /**
	 * Vista para crear una pista
	 * 
	 * @return View
	 */
    public function create(): View
    {
        return view('pistas.create');
    }

    /**
     * Guardar una pista
     * 
     * @param StorePistaRequest $request
     * @return RedirectResponse
     */
    public function store(StorePistaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $pista = Pista::create([
            'nombre'           => $data['nombre'],
            'tipo'             => $data['tipo'],
            'coste'            => $data['coste'] ?? 0,
            'duracion_reserva' => $data['duracion_reserva'],
        ]);

		// Guardar horarios
		if (isset($data['horarios'])) {
			$pista->horarios()->createMany($data['horarios']);
		}
		
		// Guardar cierres
        if (isset($data['cierres'])) {
            $pista->cierres()->createMany($data['cierres']);
        }

        return redirect()->route('pistas.index')->with('success', 'Pista creada');
    }

    /**
     * Mostrar una pista
	 * 
	 * @param Pista $pista
	 * @return View
     */
    public function show(Pista $pista): View
    {
		$reservasHoy = $pista->getReservasDeHoy();
		$pista->load('horarios','cierres');
        return view('pistas.show', compact('pista' , 'reservasHoy'));
    }

	/**
	 * Mostrar las reservas anteriores de una pista
	 * 
	 * @param Pista $pista
	 * @return View
	 */
	public function reservasAnteriores(Pista $pista): View
    {
        $reservas = $pista->getReservasAnteriores();
        $titulo = 'Reservas anteriores';

        return view('pistas.reservas', compact('pista', 'reservas', 'titulo'));
    }

	/**
	 * Mostrar las reservas futuras de una pista
	 * 
	 * @param Pista $pista
	 * @return View
	 */
	public function reservasFuturas(Pista $pista): View
    {
        $reservas = $pista->getReservasFuturas();
        $titulo = 'Reservas futuras';

        return view('pistas.reservas', compact('pista', 'reservas', 'titulo'));
    }

	/**
	 * Vista para editar una pista
	 * 
	 * @param Pista $pista
	 * @return View
	 */
    public function edit(Pista $pista): View
    {
        return view('pistas.edit', compact('pista'));
    }

    /**
	 * Actualizar una pista
	 * 
	 * @param UpdatePistaRequest $request
	 * @param Pista $pista
	 * @return RedirectResponse
	 */
    public function update(UpdatePistaRequest $request, Pista $pista): RedirectResponse
    {
        $pista->update($request->validated());

		// Actualizar horarios
		if (isset($request->horarios)) {
			$pista->horarios()->delete();
			$pista->horarios()->createMany($request->horarios);
		}
		// Actualizar cierres
		if (isset($request->cierres)) {
			$pista->cierres()->delete();
			$pista->cierres()->createMany($request->cierres);
		}
		
        return redirect()->route('pistas.show', compact('pista'))->with('success', 'Pista actualizada');
    }

    /**
	 * Eliminar una pista junto con sus horarios y cierres relacionados.
	 *
	 * @param  \App\Models\Pista  $pista
	 * @return \Illuminate\Http\RedirectResponse
	 */
    public function destroy(Pista $pista): RedirectResponse
    {
		$pista->horarios()->delete();
		$pista->cierres()->delete();
        $pista->delete();
        return redirect()->route('pistas.index')->with('success', 'Pista eliminada');
    }
}
