<?php

namespace App\Http\Controllers;

use App\Models\Noticia;
use App\Http\Requests\StoreNoticiaRequest;
use App\Http\Requests\UpdateNoticiaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NoticiasController extends Controller
{
	/**
     * Listar noticias
     *
     * @return View
     */
    public function index(): View
    {
		$noticias = Noticia::orderBy('created_at', 'desc')->paginate(6);
		return view('noticias.index', compact('noticias'));
	}

	/**
	 * Mostrar una noticia
	 * 
	 * @param Noticia $noticia
	 * @return View
	 */
	public function show(Noticia $noticia)
	{
		return view('noticias.show', compact('noticia'));
	}

	/**
	 * Vista para crear una noticia
	 * 
	 * @return View
	 */
    public function create(): View
    {
        return view('noticias.create');
    }

	/**
	 * Guardar una noticia
	 * 
	 * @param StoreNoticiaRequest $request
	 * @return RedirectResponse
	 */
    public function store(StoreNoticiaRequest $request): RedirectResponse
    {
		Noticia::create($request->validated());
        return redirect()->route('noticias.index')->with('success', 'Noticia creada');
    }

	/**
	 * Vista para editar una noticia
	 * 
	 * @param Noticia $noticia
	 * @return View
	 */
	public function edit(Noticia $noticia): View
	{
		return view('noticias.edit', compact('noticia'));
	}

	/**
	 * Actualizar una noticia
	 * 
	 * @param UpdateNoticiaRequest $request
	 * @param Noticia $noticia
	 * @return RedirectResponse
	 */
	public function update(UpdateNoticiaRequest $request, Noticia $noticia): RedirectResponse
	{
		$noticia->update($request->validated());
		return redirect()->route('noticias.show', compact('noticia'))->with('success', 'Noticia actualizada');
	}

	/**
	 * Eliminar una noticia
	 * 
	 * @param Noticia $noticia
	 * @return RedirectResponse
	 */
	public function destroy(Noticia $noticia)
    {
		$noticia->delete();
		return redirect()->route('noticias.index')->with('success', 'Noticia eliminada');
    }
}
