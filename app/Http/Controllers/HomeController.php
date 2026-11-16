<?php

namespace App\Http\Controllers;

use App\Models\Noticia;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Obtener las últimas 3 noticias
        $noticias = Noticia::orderBy('created_at', 'desc')
                            ->take(3)
                            ->get();

		if ($user != null) {
			// Obtener las reservas del usuario para hoy
			$reservasHoy = Reserva::where('user_id', $user->id)
								->whereDate('fecha_reserva', now()->format('Y-m-d'))
								->orderBy('hora_inicio', 'asc')
								->get();

			// Obtener las últimas 5 reservas jugadas por el usuario
			$reservasJugadas = Reserva::where('user_id', $user->id)
									->where('fecha_reserva', '<', now()->format('Y-m-d'))
									->orderBy('fecha_reserva', 'desc')
									->take(5)
									->get();

			// Obtener las próximas 5 reservas del usuario
			$proximasReservas = Reserva::where('user_id', $user->id)
									->where('fecha_reserva', '>', now()->format('Y-m-d'))
									->orderBy('fecha_reserva', 'asc')
									->take(5)
									->get();

			// Ranking de más partidos ganados
			$rankingMasPartidosGanados = User::rankingMasPartidosGanados(5, null);

			// Ranking de mayor porcentaje de victorias
			$rankingMayorPorcentajeVictorias = User::rankingMayorPorcentajeVictorias(5, null);

			return view('index', compact(
				'noticias', 
				'reservasHoy', 
				'reservasJugadas', 
				'proximasReservas', 
				'rankingMasPartidosGanados', 
				'rankingMayorPorcentajeVictorias'
			));
		}else{
			return view('index', compact('noticias'));
		}
    }
}
