<?php

namespace App\Policies;

use App\Models\Patients\MedicalCertificateOutPatient;
use App\Models\Users\User;
use Illuminate\Auth\Access\Response;

class MedicalCertificateOutPatientPolicy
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
    public function view(User $user, MedicalCertificateOutPatient $medicalCertificateOutPatient): bool
    {
        return in_array('view-medical-certificate-out-patient', $user->role->permission);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array('create-medical-certificate-out-patient', $user->role->permission);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, MedicalCertificateOutPatient $medicalCertificateOutPatient): bool
    {
        return in_array('edit-medical-certificate-out-patient', $user->role->permission);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MedicalCertificateOutPatient $medicalCertificateOutPatient): bool
    {
        return in_array('delete-medical-certificate-out-patient', $user->role->permission);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, MedicalCertificateOutPatient $medicalCertificateOutPatient): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, MedicalCertificateOutPatient $medicalCertificateOutPatient): bool
    {
        //
    }
}
