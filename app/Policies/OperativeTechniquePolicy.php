<?php

namespace App\Policies;

use App\Models\Patients\OperativeTechnique;
use App\Models\Users\User;
use Illuminate\Auth\Access\Response;

class OperativeTechniquePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array('view-medical-forms', $user->role->permission);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, OperativeTechnique $operativeTechnique): bool
    {
        return in_array('view-medical-forms', $user->role->permission);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array('create-medical-forms', $user->role->permission);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, OperativeTechnique $operativeTechnique): bool
    {
        return in_array('edit-medical-forms', $user->role->permission);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, OperativeTechnique $operativeTechnique): bool
    {
        return in_array('delete-medical-forms', $user->role->permission);
    }
}
