<?php

namespace App\Policies;

use App\Models\Torneo;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TorneoPolicy
{
    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'administrador';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function nextRound(User $user, Torneo $torneo): bool
    {
        return $user->role === 'administrador' && !$torneo->hayGanador();
    }

    /**
     * Determine whether the user can reserve a spot in the tournament.
     */
    public function reservar(User $user, Torneo $torneo): bool
    {
        return $user->role === 'administrador';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Torneo $torneo): bool
    {
        return $user->role === 'administrador';
    }
}
