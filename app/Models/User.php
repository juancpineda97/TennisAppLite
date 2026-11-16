<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
		'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

	/**
	 * Obtener las reservas de un usuario
	 */
	public function reservas()
    {
        return $this->hasMany(Reserva::class);  
    }

	/**
	 * Obtener los jugadores de un usuario
	 */
	public function jugadores()
    {
        return $this->hasMany(Jugador::class);  
    }

	/**
	 * Obtener las noticias de un usuario
	 */
	public function noticias()
	{
		return $this->hasMany(Noticia::class);  
	}

	/**
	 * Obtener los torneos creados por un usuario
	 */
	public function torneosCreados()
	{
		return $this->hasMany(Torneo::class, 'creador_id');  
	}
	
	/**
	 * Obtener los torneos en los que un usuario está inscrito
	 */
	public function torneosInscritos()
	{
		return $this->belongsToMany(
			Torneo::class,
			'torneo_jugador',
			'jugador_torneo_id',
			'torneo_id'
		)->withTimestamps();
	}

	/**
	 * Obtener los partidos de un usuario en torneos
	 */
	public function torneo_partidos()
	{
		return $this->hasMany(TorneoPartido::class, 'jugador_a_id')
			->orWhere('jugador_b_id', $this->id);
	}

	/***************** OTROS MÉTODOS **********************/

	/**
	 * Método que devuelve los partidos ganados por un usuario registrado
	 * 
	 * @return Collection
	 */
	public function partidosGanados()
	{
		return $this->jugadores->map(function ($jugador) {
			if($jugador->reserva->estado == 'Jugada'){
				return $jugador->esGanador() == 'ganador' ? $jugador : null;
			}
		})->filter();
	}

	/**
	 * Método que devuelve todos los partidos de un usuario registrado con reserva jugada
	 * 
	 * @return Collection
	 */
	public function partidosJugados()
	{
		return $this->jugadores->map(function ($jugador) {
			if($jugador->reserva->estado == 'Jugada'){
				return $jugador;
			}
		})->filter();
	}

	/**
	 * Método que devuelve los sets ganados por un usuario registrado
	 * 
	 * @return Collection
	 */
	public function setsGanados()
	{

		$setsGanados = collect();

		foreach ($this->jugadores as $jugador) {
			if ($jugador->reserva->estado == 'Jugada') {
				$reserva = $jugador->reserva;
				$sets = $reserva->sets;
				$es_local = $jugador->es_local;

				foreach ($sets as $set) {
					if (($set->resultado_local > $set->resultado_visitante && $es_local) ||
						($set->resultado_local < $set->resultado_visitante && !$es_local)) {
							$setsGanados->push($set);
					}
				}
			}
		}

		return $setsGanados;
	}

	
	/**
	 * Método que devuelve los últimos 5 partidos de un usuario registrado
	 * 
	 * @return Collection
	 */
	public function ultimosPartidosJugados()
	{
		return $this->jugadores()
        ->whereHas('reserva', function ($query) {
            $query->where('fecha_reserva', '<=', now());
        })
        ->with(['reserva' => function ($query) {
            $query->orderByDesc('fecha_reserva');
        }])
        ->take(5)
        ->get()
        ->sortByDesc('reserva.fecha_reserva');
	}

	/**
	 * Método que devuelve un array con con la forma del usuario en los últimos 5 partidos
	 * Con el formato V-D-E (Victoria-Derrota-Empate)
	 * 
	 * @return Array
	 */
	public function formaUltimosPartidos(): array
	{
		$ultimosPartidos = $this->ultimosPartidosJugados();

		$forma = $ultimosPartidos->map(function ($jugador) {
			if ($jugador->esGanador()) {
				return $jugador->esGanador() == 'ganador' ? 'V' : ($jugador->esGanador() == 'perdedor' ? 'D' : 'E');
			}
		})->filter()->reverse();
		
		return $forma->toArray();
	}

	/**
	 * Método que devuelve el ranking de los 10 usuarios con más partidos ganados
	 * 
	 * @param int $limite
	 * @param int $paginacion
	 * @return Array
	 */
	public static function rankingMasPartidosGanados(?int $limite = null, ?int $paginacion = null)
	{
		$usuarios = User::all();

		$usuariosOrdenados = $usuarios->map(function ($usuario) {
			return [
				'usuario' => $usuario,
				'partidos_ganados' => $usuario->partidosGanados()->count(),
				'forma' => $usuario->formaUltimosPartidos($usuario->id)
			];
		})->sortByDesc('partidos_ganados')->take($limite);
	
		// Paginación
		
		if ($paginacion) {
			$page = request()->get('page', 1); // Obtiene la página actual
			$perPage = $paginacion; // Número de elementos por página
		
			$paginated = new \Illuminate\Pagination\LengthAwarePaginator(
				$usuariosOrdenados->forPage($page, $perPage), 
				$usuariosOrdenados->count(), 
				$perPage, 
				$page, 
				['path' => request()->url(), 'query' => request()->query()]
			);

			return $paginated;
		}else{
			return $usuariosOrdenados;
		}
	}

	/**
	 * Método que devuelve el ranking de los $limite usuarios con más sets ganados
	 * 
	 * @param int $limite
	 * @param int $paginacion
	 * @return Array
	 */
	public static function rankingMasSetsGanados(?int $limite = null, ?int $paginacion = null)
	{
		$usuarios = User::all();

		$usuariosOrdenados = $usuarios->map(function ($usuario) {
			return [
				'usuario' => $usuario,
				'sets_ganados' => $usuario->setsGanados()->count(),
				'forma' => $usuario->formaUltimosPartidos($usuario->id)
			];
		})->sortByDesc('sets_ganados')->take($limite);

		// Paginación
		
		if ($paginacion) {
			$page = request()->get('page', 1); // Obtiene la página actual
			$perPage = $paginacion; // Número de elementos por página
		
			$paginated = new \Illuminate\Pagination\LengthAwarePaginator(
				$usuariosOrdenados->forPage($page, $perPage), 
				$usuariosOrdenados->count(), 
				$perPage, 
				$page, 
				['path' => request()->url(), 'query' => request()->query()]
			);

			return $paginated;
		}else{
			return $usuariosOrdenados;
		}
	}

	/**
	 * Método que devuelve el ranking de los $limite usuarios con mayor porcentaje de victorias
	 * 
	 * @param int $limite
	 * @param int $paginacion
	 * @return Array
	 */
	public static function rankingMayorPorcentajeVictorias(?int $limite = null, ?int $paginacion = null)
	{
		$usuarios = User::all();

		$usuariosOrdenados = $usuarios->map(function ($usuario) {
			$partidosJugados = $usuario->partidosJugados()->count();
			$partidosGanados = $usuario->partidosGanados()->count();
			$porcentaje = $partidosJugados > 0 ? ($partidosGanados / $partidosJugados) * 100 : 0;

			return [
				'usuario' => $usuario,
				'porcentaje_victorias' => $porcentaje,
				'forma' => $usuario->formaUltimosPartidos($usuario->id)
			];
		})->sortByDesc('porcentaje_victorias')->take($limite);

		// Paginación
		
		if ($paginacion) {
			$page = request()->get('page', 1); // Obtiene la página actual
			$perPage = $paginacion; // Número de elementos por página
		
			$paginated = new \Illuminate\Pagination\LengthAwarePaginator(
				$usuariosOrdenados->forPage($page, $perPage), 
				$usuariosOrdenados->count(), 
				$perPage, 
				$page, 
				['path' => request()->url(), 'query' => request()->query()]
			);

			return $paginated;
		}else{
			return $usuariosOrdenados;
		}
	}

	/**
	 * Método que devuelve el ranking de los $limite usuarios con mas partidos jugados
	 * 
	 * @param int $limite
	 * @param int $paginacion
	 * @return Array
	 */
	public static function rankingMasPartidosJugados(?int $limite = null, ?int $paginacion = null)
	{
		$usuarios = User::all();

		$usuariosOrdenados = $usuarios->map(function ($usuario) {
			return [
				'usuario' => $usuario,
				'partidos_jugados' => $usuario->partidosJugados()->count(),
				'forma' => $usuario->formaUltimosPartidos($usuario->id)
			];
		})->sortByDesc('partidos_jugados')->take($limite);

		// Paginación
		
		if ($paginacion) {
			$page = request()->get('page', 1); // Obtiene la página actual
			$perPage = $paginacion; // Número de elementos por página
		
			$paginated = new \Illuminate\Pagination\LengthAwarePaginator(
				$usuariosOrdenados->forPage($page, $perPage), 
				$usuariosOrdenados->count(), 
				$perPage, 
				$page, 
				['path' => request()->url(), 'query' => request()->query()]
			);

			return $paginated;
		}else{
			return $usuariosOrdenados;
		}
	}
}