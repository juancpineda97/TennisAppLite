<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoticiaRequest;
use App\Http\Requests\UpdateNoticiaRequest;
use App\Models\Noticia;

class NoticiaController extends Controller
{
	/**
	 * Listar noticias
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
    public function index(): \Illuminate\Http\JsonResponse
    {
        return response()->json(Noticia::paginate(4), 200);
    }

	/**
	 * Mostrar noticia
	 *
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function show($id): \Illuminate\Http\JsonResponse
    {
        $noticia = Noticia::find($id);

        if (!$noticia) {
            return response()->json(['message' => 'Noticia no encontrada'], 404);
        }

        return response()->json($noticia, 200);
    }

	/**
	 * Crear noticia
	 *
	 * @param StoreNoticiaRequest $request
	 * @return \Illuminate\Http\JsonResponse
	 */
    public function store(StoreNoticiaRequest $request): \Illuminate\Http\JsonResponse
    {
        $noticia = Noticia::create($request->validated());

        return response()->json($noticia, 201);
    }

	/**
	 * Actualizar noticia
	 *
	 * @param UpdateNoticiaRequest $request
	 * @return \Illuminate\Http\JsonResponse
	 */
    public function update(UpdateNoticiaRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        $noticia = Noticia::find($id);

        if (!$noticia) {
            return response()->json(['message' => 'Noticia no encontrada'], 404);
        }

        $noticia->update($request->validated());

        return response()->json($noticia, 200);
    }

	/**
	 * Eliminar noticia
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        $noticia = Noticia::find($id);

        if (!$noticia) {
            return response()->json(['message' => 'Noticia no encontrada'], 404);
        }

        $noticia->delete();

        return response()->json(['message' => 'Noticia eliminada'], 200);
    }

	/**
	 * Mostrar el usuario que ha creado la noticia
	 * 
	 * @param $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getNoticiaUsuario($id): \Illuminate\Http\JsonResponse
	{
		$noticia = Noticia::find($id);

		if (!$noticia) {
			return response()->json(['message' => 'Noticia no encontrada'], 404);
		}

		return response()->json($noticia->user, 200);
	}
}
