<?php

use App\Http\Controllers\NoticiasController;
use App\Http\Controllers\PistasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RankingsController;
use App\Http\Controllers\ReservasController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TorneoController;
use Illuminate\Support\Facades\Route;;

Route::get('/', [HomeController::class, 'index'])->name('index');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/**
 * Rutas para las noticias
 */
Route::get('/noticias', [NoticiasController::class, 'index'])->name('noticias.index');
Route::get('/noticias/{noticia}', [NoticiasController::class, 'show'])->name('noticias.show');
Route::delete('/noticias/{noticia}', [NoticiasController::class, 'destroy'])->name('noticias.destroy')->middleware('can:delete,noticia');
Route::get('/noticia/crear', [NoticiasController::class, 'create'])->name('noticias.create')->middleware('can:create,App\Models\Noticia');
Route::post('/noticias', [NoticiasController::class, 'store'])->name('noticias.store')->middleware('can:create,App\Models\Noticia');
Route::get('/noticias/{noticia}/editar', [NoticiasController::class, 'edit'])->name('noticias.edit')->middleware('can:update,noticia');
Route::put('/noticias/{noticia}', [NoticiasController::class, 'update'])->name('noticias.update')->middleware('can:update,noticia');

/**
 * Rutas para las pistas
 */
Route::middleware('can:viewAny,App\Models\Pista')->group(function () {
    Route::get('pistas', [PistasController::class, 'index'])->name('pistas.index');   
    Route::get('pistas/create', [PistasController::class, 'create'])->name('pistas.create')->middleware('can:create,App\Models\Pista');
    Route::post('pistas', [PistasController::class, 'store'])->name('pistas.store')->middleware('can:create,App\Models\Pista');
    Route::get('pistas/{pista}', [PistasController::class, 'show'])->name('pistas.show')->middleware('can:view,pista');
	Route::get('pistas/{pista}/reservas/anteriores', [PistasController::class, 'reservasAnteriores'])->name('pistas.reservas.anteriores')->middleware('can:view,pista');
	Route::get('pistas/{pista}/reservas/futuras', [PistasController::class, 'reservasFuturas'])->name('pistas.reservas.futuras')->middleware('can:view,pista');
    Route::get('pistas/{pista}/edit', [PistasController::class, 'edit'])->name('pistas.edit')->middleware('can:update,pista');
    Route::put('pistas/{pista}', [PistasController::class, 'update'])->name('pistas.update')->middleware('can:update,pista');
    Route::delete('pistas/{pista}', [PistasController::class, 'destroy'])->name('pistas.destroy')->middleware('can:delete,pista');
});

/**
 * Rutas para las reservas
 */

Route::middleware('auth')->group(function () {
    Route::get('reservas', [ReservasController::class, 'index'])->name('reservas.index');
    Route::get('reservas/buscar', [ReservasController::class, 'showSearchForm'])->name('reservas.search');
	Route::post('reservas/buscar', [ReservasController::class, 'search'])->name('reservas.search'); // Para las resevas de los torneos
	Route::get('reservas/{reserva}', [ReservasController::class, 'show'])->name('reservas.show')->middleware('can:view,reserva');
    Route::post('reservas', [ReservasController::class, 'store'])->name('reservas.store');
    Route::delete('reservas/{reserva}/cancelar', [ReservasController::class, 'cancel'])->name('reservas.cancel')->middleware('can:cancel,reserva');
	Route::get('reservas/{reserva}/add-players', [ReservasController::class, 'addPlayers'])->name('reservas.addPlayers')->middleware('can:addPlayers,reserva');
    Route::post('reservas/{reserva}/set-tipo-partido', [ReservasController::class, 'setTipoPartido'])->name('reservas.setTipoPartido')->middleware('can:changePlayers,reserva');
	Route::delete('reservas/{reserva}/jugadores', [ReservasController::class, 'eliminarJugadores'])->name('reservas.eliminarJugadores')->middleware('can:changePlayers,reserva');
});

/**
 * Rutas para los rankings
 */

 Route::middleware('auth')->group(function () {
    Route::get('/ranking', [RankingsController::class, 'showRankings'])->name('ranking.index');
	Route::get('/ranking/partidos-ganados', [RankingsController::class, 'showRankingPartidosGanados'])->name('ranking.partidosGanados');
	Route::get('/ranking/sets-ganados', [RankingsController::class, 'showRankingSetsGanados'])->name('ranking.setsGanados');
	Route::get('/ranking/porcentaje-victorias', [RankingsController::class, 'showRankingPorcentajeVictorias'])->name('ranking.porcentajeVictorias');
	Route::get('/ranking/partidos-jugados', [RankingsController::class, 'showRankingPartidosJugados'])->name('ranking.partidosJugados');
});

/**
 * Rutas para los torneos
 */
Route::middleware('auth')->group(function () {
    Route::get('torneos', [TorneoController::class, 'index'])->name('torneos.index');
    Route::post('torneos', [TorneoController::class, 'store'])->name('torneos.store')->middleware('can:create,\App\Models\Torneo');
    Route::get('/torneos/crear', [TorneoController::class, 'create'])->name('torneos.create')->middleware('can:create,\App\Models\Torneo');
    Route::get('torneos/{torneo}', [TorneoController::class, 'show'])->name('torneos.show');
    Route::delete('torneos/{torneo}', [TorneoController::class, 'destroy'])->name('torneos.destroy')->middleware('can:delete,torneo');
	Route::post('torneos/{torneo}/proxima-ronda', [TorneoController::class, 'proximaRonda'])->name('torneos.proximaRonda')->middleware('can:nextRound,torneo');
});


require __DIR__.'/auth.php';
