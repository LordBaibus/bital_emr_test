<?php

namespace App\Policies;

use App\Models\Patients\MedicalCertificateInPatient;
use App\Models\Users\User;
use Illuminate\Auth\Access\Response;

class MedicalCertificateInPatientPolicy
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
    public function view(User $user, MedicalCertificateInPatient $medicalCertificateInPatient): bool
    {
        return in_array('view-medical-certificate-in-patient', $user->role->permission);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array('create-medical-certificate-in-patient', $user->role->permission);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, MedicalCertificateInPatient $medicalCertificateInPatient): bool
    {
        return in_array('edit-medical-certificate-in-patient', $user->role->permission);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MedicalCertificateInPatient $medicalCertificateInPatient): bool
    {
        return in_array('delete-medical-certificate-in-patient', $user->role->permission);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, MedicalCertificateInPatient $medicalCertificateInPatient): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, MedicalCertificateInPatient $medicalCertificateInPatient): bool
    {
        //
    }
}
