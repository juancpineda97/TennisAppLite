<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\PistaController;
use App\Http\Controllers\Api\ReservaController;
use App\Http\Controllers\Api\SetController;
use App\Http\Controllers\Api\JugadorController;
use App\Http\Controllers\Api\NoticiaController;

/**
 * Rutas API - Usuarios
 */
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('api.users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('api.users.show');
	Route::get('/users/{user}/reservas', [UserController::class, 'getUserReservas'])->name('api.users.getUserReservas');
	Route::get('/users/{user}/partidos', [UserController::class, 'getUserPartidos'])->name('api.users.getUserPartidos');
	Route::get('/users/{user}/noticias', [UserController::class, 'getUserNoticias'])->name('api.users.getUserNoticias');
});


/**
 * Rutas API - Pistas
 */
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/pistas', [PistaController::class, 'index'])->name('api.pistas.index');
    Route::get('/pistas/{pista}', [PistaController::class, 'show'])->name('api.pistas.show');
    Route::post('/pistas', [PistaController::class, 'store'])->name('api.pistas.store');
    Route::put('/pistas/{pista}', [PistaController::class, 'update'])->name('api.pistas.update');
    Route::delete('/pistas/{pista}', [PistaController::class, 'destroy'])->name('api.pistas.destroy');
	Route::get('/pistas/{pista}/reservas', [PistaController::class, 'getPistaReservas'])->name('api.pistas.reservas');
});

/**
 * Rutas API - Reservas
 */
Route::middleware('auth:sanctum')->group(function () {
	Route::get('/reservas', [ReservaController::class, 'index'])->name('api.reservas.index');
    Route::get('/reservas/{reserva}', [ReservaController::class, 'show'])->name('api.reservas.show');
    Route::post('/reservas', [ReservaController::class, 'store'])->name('api.reservas.store');
    Route::delete('/reservas/{reserva}', [ReservaController::class, 'destroy'])->name('api.reservas.destroy');
	Route::get('/reservas/{reserva}/user', [ReservaController::class, 'getReservaUser'])->name('api.reservas.user');
    Route::get('/reservas/{reserva}/pista', [ReservaController::class, 'getReservaPista'])->name('api.reservas.pista');
    Route::get('/reservas/{reserva}/jugadores', [ReservaController::class, 'getReservaJugadores'])->name('api.reservas.jugadores');
    Route::get('/reservas/{reserva}/sets', [ReservaController::class, 'getReservaSets'])->name('api.reservas.sets');
});

/**
 * Rutas API - Sets
 */
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/sets', [SetController::class, 'index'])->name('api.sets.index');
    Route::get('/sets/{set}', [SetController::class, 'show'])->name('api.sets.show');
    Route::post('/sets', [SetController::class, 'store'])->name('api.sets.store');
    Route::delete('/sets/{set}', [SetController::class, 'destroy'])->name('api.sets.destroy');
	Route::get('/sets/{set}/reserva', [SetController::class, 'getSetReserva'])->name('api.sets.reserva');
});

/**
 * Rutas API - Jugadores (Partidos)
 */
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/jugadores', [JugadorController::class, 'index'])->name('api.jugadores.index');
    Route::get('/jugadores/{jugador}', [JugadorController::class, 'show'])->name('api.jugadores.show');
    Route::post('/jugadores', [JugadorController::class, 'store'])->name('api.jugadores.store');
    Route::delete('/jugadores/{jugador}', [JugadorController::class, 'destroy'])->name('api.jugadores.destroy');
	Route::get('/jugadores/{jugador}/usuario', [JugadorController::class, 'getJugadorUsuario'])->name('api.jugadores.usuario');
	Route::get('/jugadores/{jugador}/reserva', [JugadorController::class, 'getJugadorReserva'])->name('api.jugadores.reserva');
});

/**
 * Rutas API - Noticias
 */
Route::middleware('auth:sanctum')->group(function () {
	Route::get('/noticias', [NoticiaController::class, 'index'])->name('api.noticias.index');
    Route::get('/noticias/{noticia}', [NoticiaController::class, 'show'])->name('api.noticias.show');
    Route::post('/noticias', [NoticiaController::class, 'store'])->name('api.noticias.store');
	Route::put('/noticias/{noticia}', [NoticiaController::class, 'update'])->name('api.noticias.update');
    Route::delete('/noticias/{noticia}', [NoticiaController::class, 'destroy'])->name('api.noticias.destroy');
	Route::get('/noticias/{noticia}/usuario', [NoticiaController::class, 'getNoticiaUsuario'])->name('api.noticias.usuario');
});