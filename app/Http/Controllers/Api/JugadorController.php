<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Jugador;
use App\Http\Requests\StoreJugadorRequest;

class JugadorController extends Controller
{
    /**
	 * Listar jugadores
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function index(): \Illuminate\Http\JsonResponse
	{
		return response()->json(Jugador::all(), 200);
	}

	/**
	 * Mostrar jugador
	 *
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function show($id): \Illuminate\Http\JsonResponse
    {
        $jugador = Jugador::find($id);

        if (!$jugador) {
            return response()->json(['message' => 'Jugador no encontrado'], 404);
        }

        return response()->json($jugador, 200);
    }

	/**
	 * Crear jugador
	 *
	 * @param StorePistaRequest $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function store(StoreJugadorRequest $request): \Illuminate\Http\JsonResponse
    {
        $jugador = Jugador::create($request->validated());

        return response()->json($jugador, 201);
    }

	/**
	 * Eliminar jugador
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function destroy($id): \Illuminate\Http\JsonResponse
    {
        $jugador = Jugador::find($id);

        if (!$jugador) {
            return response()->json(['message' => 'Jugador no encontrado'], 404);
        }

        $jugador->delete();

        return response()->json(['message' => 'Jugador eliminado'], 200);
    }

	/**
	 * Obtener reserva de un jugador
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getJugadorReserva($id): \Illuminate\Http\JsonResponse
	{
		$jugador = Jugador::find($id);

		if (!$jugador) {
			return response()->json(['message' => 'Jugador no encontrado'], 404);
		}

		return response()->json($jugador->reserva, 200);
	}

	/**
	 * Obtener usuario de un jugador
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getJugadorUsuario($id): \Illuminate\Http\JsonResponse
	{
		$jugador = Jugador::find($id);

		if (!$jugador) {
			return response()->json(['message' => 'Jugador no encontrado'], 404);
		}

		if (!$jugador->usuario) {
			return response()->json(['message' => 'El jugador es invitado'], 200);
		}

		return response()->json($jugador->usuario, 200);
	}
}
