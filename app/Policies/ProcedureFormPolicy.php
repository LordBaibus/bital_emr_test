<?php

namespace App\Policies;

use App\Models\Patients\ProcedureForm;
use App\Models\Users\User;
use Illuminate\Auth\Access\Response;

class ProcedureFormPolicy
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
    public function view(User $user, ProcedureForm $procedureForm): bool
    {
        return in_array('view-procedure-form', $user->role->permission);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array('create-procedure-form', $user->role->permission);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ProcedureForm $procedureForm): bool
    {
        return in_array('update-procedure-form', $user->role->permission);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ProcedureForm $procedureForm): bool
    {
        return in_array('delete-procedure-form', $user->role->permission);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ProcedureForm $procedureForm): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ProcedureForm $procedureForm): bool
    {
        //
    }
}
