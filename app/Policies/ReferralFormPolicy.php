<?php

namespace App\Policies;

use App\Models\Patients\ReferralForm;
use App\Models\Users\User;
use Illuminate\Auth\Access\Response;

class ReferralFormPolicy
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
    public function view(User $user, ReferralForm $referralForm): bool
    {
        return in_array('view-referral-form', $user->role->permission);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array('create-referral-form', $user->role->permission);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ReferralForm $referralForm): bool
    {
        return in_array('edit-referral-form', $user->role->permission);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ReferralForm $referralForm): bool
    {
        return in_array('delete-referral-form', $user->role->permission);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ReferralForm $referralForm): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ReferralForm $referralForm): bool
    {
        //
    }
}
