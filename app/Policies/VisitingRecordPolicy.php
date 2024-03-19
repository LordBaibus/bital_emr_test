<?php

namespace App\Policies;

use App\Models\Users\User;
use App\Models\Patients\VisitingRecord;
use Illuminate\Auth\Access\Response;

class VisitingRecordPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array('view-visiting-record', $user->role->permission);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, VisitingRecord $visitingRecord): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array('create-visiting-record', $user->role->permission);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, VisitingRecord $visitingRecord): bool
    {
        return in_array('edit-visiting-record', $user->role->permission);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, VisitingRecord $visitingRecord): bool
    {
        return in_array('delete-visiting-record', $user->role->permission);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, VisitingRecord $visitingRecord): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, VisitingRecord $visitingRecord): bool
    {
        //
    }
}
