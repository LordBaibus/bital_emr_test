<?php

namespace App\Policies;

use App\Models\Patients\MedicalClearance;
use App\Models\Users\User;
use Illuminate\Auth\Access\Response;

class MedicalClearancePolicy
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
    public function view(User $user, MedicalClearance $medicalClearance): bool
    {
        return in_array('view-medical-clearance', $user->role->permission);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array('create-medical-clearance', $user->role->permission);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, MedicalClearance $medicalClearance): bool
    {
        return in_array('edit-medical-clearance', $user->role->permission);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MedicalClearance $medicalClearance): bool
    {
        return in_array('delete-medical-clearance', $user->role->permission);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, MedicalClearance $medicalClearance): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, MedicalClearance $medicalClearance): bool
    {
        //
    }
}
