<?php

namespace App\Policies;

use App\Models\Users\Role;
use App\Models\Users\User;
use Illuminate\Auth\Access\Response;

class RolePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array('view-user-credentials', $user->role->permission);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Role $role): bool
    {
        return in_array('view-user-credentials', $user->role->permission);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array('create-user-credentials', $user->role->permission);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Role $role): bool
    {
        return in_array('edit-user-credentials', $user->role->permission);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Role $role): bool
    {
        return in_array('delete-user-credentials', $user->role->permission);
    }
}
