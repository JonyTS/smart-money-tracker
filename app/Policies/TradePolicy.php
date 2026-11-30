<?php

namespace App\Policies;

use App\Models\Trade;
use App\Models\User;

class TradePolicy
{
    /**
     * Cualquier usuario autenticado puede ver y crear trades.
     */
    public function viewAny(User $user): bool
    {
        return $user->status === 'ACTIVE';
    }

    public function create(User $user): bool
    {
        return $user->status === 'ACTIVE';
    }

    /**
     * Solo un ADMIN puede eliminar trades de la base de datos.
     */
    public function delete(User $user, Trade $trade): bool
    {
        return strtoupper($user->role) === 'ADMIN';
    }

    /**
     * Solo un ADMIN puede editar riesgo, gestionar usuarios o restaurar la BD.
     */
    public function manageAdmin(User $user): bool
    {
        return strtoupper($user->role) === 'ADMIN';
    }

    public function update(User $user, Trade $trade): bool
    {
        return $user->status === 'ACTIVE';
    }
}