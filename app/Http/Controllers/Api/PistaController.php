<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pista;
use App\Http\Requests\StorePistaRequest;
use App\Http\Requests\UpdatePistaRequest;

class PistaController extends Controller
{
    /**
	 * Listar pistas
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function index(): \Illuminate\Http\JsonResponse
	{
		return response()->json(Pista::all(), 200);
	}

	/**
	 * Mostrar pista
	 *
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function show($id): \Illuminate\Http\JsonResponse
    {
        $pista = Pista::find($id);

        if (!$pista) {
            return response()->json(['message' => 'Pista no encontrada'], 404);
        }

        return response()->json($pista, 200);
    }

	/**
	 * Crear pista
	 *
	 * @param StorePistaRequest $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function store(StorePistaRequest $request): \Illuminate\Http\JsonResponse
    {
        $pista = Pista::create($request->validated());

        return response()->json($pista, 201);
    }

	/**
	 * Actualizar pista
	 * 
	 * @param UpdatePistaRequest $request
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function update(UpdatePistaRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        $pista = Pista::find($id);

        if (!$pista) {
            return response()->json(['message' => 'Pista no encontrada'], 404);
        }

        $pista->update($request->validated());

        return response()->json($pista, 200);
    }

	/**
	 * Eliminar pista
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function destroy($id): \Illuminate\Http\JsonResponse
    {
        $pista = Pista::find($id);

        if (!$pista) {
            return response()->json(['message' => 'Pista no encontrada'], 404);
        }

        $pista->delete();

        return response()->json(['message' => 'Pista eliminada'], 200);
    }

	/**
	 * Obtener reservas de una pista
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getPistaReservas($id): \Illuminate\Http\JsonResponse
	{
		$pista = Pista::find($id);

		if (!$pista) {
			return response()->json(['message' => 'Pista no encontrada'], 404);
		}

		return response()->json($pista->reservas, 200);
	}
	
}
