<?php

namespace App\Policies;

use App\Models\Patients\ClinicalAbstract;
use App\Models\Users\User;
use Illuminate\Auth\Access\Response;

class ClinicalAbstractPolicy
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
    public function view(User $user, ClinicalAbstract $clinicalAbstract): bool
    {
        return in_array('view-clinical-abstract', $user->role->permission);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array('create-clinical-abstract', $user->role->permission);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ClinicalAbstract $clinicalAbstract): bool
    {
        return in_array('edit-clinical-abstract', $user->role->permission);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ClinicalAbstract $clinicalAbstract): bool
    {
        return in_array('delete-clinical-abstract', $user->role->permission);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ClinicalAbstract $clinicalAbstract): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ClinicalAbstract $clinicalAbstract): bool
    {
        //
    }
}
