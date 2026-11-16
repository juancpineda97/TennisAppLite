<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Http\Requests\StoreReservaRequest;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    /**
	 * Listar reservas
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
    public function index(): \Illuminate\Http\JsonResponse
    {
        return response()->json(Reserva::all(), 200);
    }

	/**
	 * Mostrar reserva
	 *
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
    public function show($id): \Illuminate\Http\JsonResponse
    {
        $reserva = Reserva::find($id);

        if (!$reserva) {
            return response()->json(['message' => 'Reserva no encontrada'], 404);
        }

        return response()->json($reserva, 200);
    }

	/**
	 * Crear reserva
	 *
	 * @param StorePistaRequest $request
	 * @return \Illuminate\Http\JsonResponse
	 */
    public function store(StoreReservaRequest $request)
    {
        $reserva = Reserva::create($request->validated());

        return response()->json($reserva, 201);
    }

	/**
	 * Eliminar reserva
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
    public function destroy($id)
    {
        $reserva = Reserva::find($id);

        if (!$reserva) {
            return response()->json(['message' => 'Reserva no encontrada'], 404);
        }

        $reserva->delete();

        return response()->json(['message' => 'Reserva eliminada'], 200);
    }

	/**
	 * Obtener usuario de la reserva
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getReservaUser($id): \Illuminate\Http\JsonResponse
	{
		$reserva = Reserva::find($id);

		if (!$reserva) {
			return response()->json(['message' => 'Reserva no encontrada'], 404);
		}

		return response()->json($reserva->user, 200);
	}

	/**
	 * Obtener pista de la reserva
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getReservaPista($id): \Illuminate\Http\JsonResponse
	{
		$reserva = Reserva::find($id);

		if (!$reserva) {
			return response()->json(['message' => 'Reserva no encontrada'], 404);
		}

		return response()->json($reserva->pista, 200);
	}

	/**
	 * Obtener jugadores de la reserva
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getReservaJugadores($id): \Illuminate\Http\JsonResponse
	{
		$reserva = Reserva::find($id);

		if (!$reserva) {
			return response()->json(['message' => 'Reserva no encontrada'], 404);
		}

		return response()->json($reserva->jugadores, 200);
	}

	/**
	 * Obtener sets de la reserva
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getReservaSets($id): \Illuminate\Http\JsonResponse
	{
		$reserva = Reserva::find($id);

		if (!$reserva) {
			return response()->json(['message' => 'Reserva no encontrada'], 404);
		}

		return response()->json($reserva->sets, 200);
	}
}
