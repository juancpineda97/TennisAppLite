<?php

namespace App\Policies;

use App\Models\Reserva;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReservaPolicy
{
    /**
     * Determine whether the user can view the reserva.
     */
    public function view(User $user, Reserva $reserva): bool
    {
        return $user->id === $reserva->user_id or $user->role === 'administrador';
    }

    /**
     * Determine whether the user can delete the reserva.
     */
    public function cancel(User $user, Reserva $reserva): bool
    {
        return ($user->id === $reserva->user_id or $user->role === 'administrador') && $reserva->estado === 'Pendiente';
    }

	/**
	 * Determine whether the user can add players to the reserva.
	 */
	public function addPlayers(User $user, Reserva $reserva): bool
	{
		return ($user->id === $reserva->user_id or $user->role === 'administrador') && $reserva->estado === 'Jugada';
	}

	/**
	 * Determina cuando se pueden cambiar los jugadores de la reserva.
	 */
	public function changePlayers(User $user, Reserva $reserva): bool
	{
		return ($user->id === $reserva->user_id or $user->role === 'administrador') && $reserva->estado === 'Jugada' && !$reserva->torneoPartido;
	}
	
}
