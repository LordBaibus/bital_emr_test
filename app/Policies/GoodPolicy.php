<?php

namespace App\Policies;

use App\Models\References\Good;
use App\Models\Users\User;
use Illuminate\Auth\Access\Response;

class GoodPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Good $good): bool
    {
        return in_array('view-goods', $user->role->permission);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array('create-goods', $user->role->permission);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Good $good): bool
    {
        return in_array('edit-goods', $user->role->permission);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Good $good): bool
    {
        return in_array('delete-goods', $user->role->permission);//
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Good $good): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Good $good): bool
    {
        //
    }
}
