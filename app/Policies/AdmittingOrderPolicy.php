<?php

namespace App\Policies;

use App\Models\Patients\AdmittingOrder;
use App\Models\Users\User;
use Illuminate\Auth\Access\Response;

class AdmittingOrderPolicy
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
    public function view(User $user, AdmittingOrder $admittingOrder): bool
    {
        return in_array('view-admitting-order', $user->role->permission);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array('create-admitting-order', $user->role->permission);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, AdmittingOrder $admittingOrder): bool
    {
        return in_array('edit-admitting-order', $user->role->permission);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, AdmittingOrder $admittingOrder): bool
    {
        return in_array('delete-admitting-order', $user->role->permission);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, AdmittingOrder $admittingOrder): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, AdmittingOrder $admittingOrder): bool
    {
        //
    }
}
