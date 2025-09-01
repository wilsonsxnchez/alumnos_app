<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determinar si el usuario puede ver el listado de usuarios.
     */
    public function viewAny(User $user)
    {
        return $user->is_admin; // solo docentes/admin
    }

    /**
     * Determinar si el usuario puede ver un usuario específico.
     */
    public function view(User $user, User $model)
    {
        return $user->is_admin || $user->id === $model->id;
    }

    /**
     * Determinar si el usuario puede actualizar un usuario.
     */
    public function update(User $user, User $model)
    {
        return $user->id === $model->id; // solo puede actualizar su propio perfil
    }

    /**
     * Determinar si el usuario puede eliminar un usuario.
     */
    public function delete(User $user, User $model)
    {
        return $user->is_admin && $user->id !== $model->id; // admin puede eliminar otros
    }
}