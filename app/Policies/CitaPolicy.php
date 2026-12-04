<?php

namespace App\Policies;

use App\Models\Cita;
use App\Models\User;

class CitaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff() || $user->role === User::ROLE_CLIENTE;
    }

    public function view(User $user, Cita $cita): bool
    {
        return $user->isStaff() || $cita->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_RECEPCION, User::ROLE_CLIENTE], true);
    }

    public function update(User $user, Cita $cita): bool
    {
        return $user->isStaff() || ($cita->user_id === $user->id && $cita->estado === 'pendiente');
    }

    public function delete(User $user, Cita $cita): bool
    {
        return $user->isStaff() || ($cita->user_id === $user->id && $cita->estado === 'pendiente');
    }
}
