<?php

namespace App\Policies;

use App\Models\Movement;
use App\Models\User;

class MovementPolicy
{
    public function create(User $user, int $warehouseId): bool
    {
        return $user->can('registrar movimiento')
            && $user->warehouse_id === $warehouseId;
    }

    public function approve(User $user, Movement $movement): bool
    {
        return $user->can('aprobar movimiento');
    }
}