<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RankingsController extends Controller
{
    /**
     * Mostrar los rankings de la página principal
     */
    public function showRankings(){
        $rankingMasPartidosGanados = User::rankingMasPartidosGanados(10, null);
        $rankingMasSetsGanados = User::rankingMasSetsGanados(10, null);
        $rankingMayorPorcentajeVictorias = User::rankingMayorPorcentajeVictorias(10, null);
        $rankingMasPartidosJugados = User::rankingMasPartidosJugados(10, null);

        return view('rankings.index', compact(
            'rankingMasPartidosGanados', 
            'rankingMasSetsGanados', 
            'rankingMayorPorcentajeVictorias', 
            'rankingMasPartidosJugados'
        ));
    }

	/**
	 * Mostrar el ranking de partidos ganados
	 */
	public function showRankingPartidosGanados()
	{
		$items = User::rankingMasPartidosGanados(null, 10);
		$titulo = 'Usuarios con más partidos ganados';

		return view('rankings.ranking', compact('items', 'titulo'));
	}

	/**
	 * Mostrar el ranking de sets ganados
	 */
	public function showRankingSetsGanados()
	{
		$items = User::rankingMasSetsGanados(null, 10);
		$titulo = 'Usuarios con más sets ganados';

		return view('rankings.ranking', compact('items', 'titulo'));
	}

	/**
	 * Mostrar el ranking de porcentaje de victorias
	 */
	public function showRankingPorcentajeVictorias()
	{
		$items = User::rankingMayorPorcentajeVictorias(null, 10);
		$titulo = 'Usuarios con mayor porcentaje de victorias';

		return view('rankings.ranking', compact('items', 'titulo'));
	}

	/**
	 * Mostrar el ranking de partidos jugados
	 */
	public function showRankingPartidosJugados()
	{
		$items = User::rankingMasPartidosJugados(null, 10);
		$titulo = 'Usuarios con más partidos jugados';

		return view('rankings.ranking', compact('items', 'titulo'));
	}
}
