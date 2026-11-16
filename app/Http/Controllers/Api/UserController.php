<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Jugador;

class UserController extends Controller
{
	/**
	 * Listar usuarios
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function index(): \Illuminate\Http\JsonResponse
	{
		return response()->json(User::all(), 200);
	}

	/**
	 * Mostrar usuario
	 *
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function show($id): \Illuminate\Http\JsonResponse
	{
		$user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
        return response()->json($user, 200);
	}

	/**
	 * Obtener reservas de un usuario
	 *
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getUserReservas($id): \Illuminate\Http\JsonResponse
	{
		$user = User::find($id);

		if (!$user) {
			return response()->json(['message' => 'Usuario no encontrado'], 404);
		}
		return response()->json($user->reservas, 200);
	}

	/**
	 * Obtener partidos (Tabla Jugadores) de un usuario
	 *
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getUserPartidos($id): \Illuminate\Http\JsonResponse
	{
		$user = User::find($id);

		if (!$user) {
			return response()->json(['message' => 'Usuario no encontrado'], 404);
		}
		
		return response()->json($user->jugadores, 200);
	}

	/**
	 * Obtener noticias de un usuario
	 *
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getUserNoticias($id): \Illuminate\Http\JsonResponse
	{
		$user = User::find($id);

		if (!$user) {
			return response()->json(['message' => 'Usuario no encontrado'], 404);
		}

		return response()->json($user->noticias, 200);
	}
}
