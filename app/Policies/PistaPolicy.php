<?php

namespace App\Policies;

use App\Models\Pista;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PistaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'administrador';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Pista $pista): bool
    {
        return $user->role === 'administrador';
    }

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
    public function update(User $user, Pista $pista): bool
    {
        return $user->role === 'administrador';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Pista $pista): bool
    {
        return $user->role === 'administrador';
    }
}
