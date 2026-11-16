<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Set;
use App\Http\Requests\StoreSetRequest;

class SetController extends Controller
{
    /**
	 * Listar sets
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
    public function index(): \Illuminate\Http\JsonResponse
    {
        return response()->json(Set::all(), 200);
    }

	/**
	 * Mostrar set
	 *
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
    public function show($id): \Illuminate\Http\JsonResponse
    {
        $set = Set::find($id);

        if (!$set) {
            return response()->json(['message' => 'Set no encontrado'], 404);
        }

        return response()->json($set, 200);
    }

	/**
	 * Crear set
	 *
	 * @param StorePistaRequest $request
	 * @return \Illuminate\Http\JsonResponse
	 */
    public function store(StoreSetRequest $request): \Illuminate\Http\JsonResponse
    {
        $set = Set::create($request->validated());

        return response()->json($set, 201);
    }

	/**
	 * Eliminar set
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        $set = Set::find($id);

        if (!$set) {
            return response()->json(['message' => 'Set no encontrado'], 404);
        }

        $set->delete();

        return response()->json(['message' => 'Set eliminado'], 200);
    }

	/**
	 * Obtener reserva del set
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getSetReserva($id): \Illuminate\Http\JsonResponse
	{
		$set = Set::find($id);

		if (!$set) {
			return response()->json(['message' => 'Set no encontrado'], 404);
		}

		return response()->json($set->reserva, 200);
	}
}
