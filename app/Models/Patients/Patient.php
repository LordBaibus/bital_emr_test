<?php

namespace App\Models\Patients;

use App\Models\DocumentCount;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'birthdate',
        'gender',
        'civil_status',
        'height',
        'weight',
        'mobile',
        'telephone',
        'type_of_transaction',
        'address',
        'notes',
        'occupation',
        'company_name',
        'guardian_name',
        'relationship',
        'guardian_address',
        'referring_physician',
        'primary_care_physician',
        'primary_care_physician',
        'referring_institution'
    ];

    protected function casts(): array
    {
        return [
            'birthdate' => 'date'
        ];
    }

    public function documentCount(): HasOne
    {
        return $this->hasOne(DocumentCount::class);
    }

    public function visitingRecords(): HasMany
    {
        return $this->hasMany(VisitingRecord::class);
    }

    public function laboratoryRecords(): HasMany
    {
        return $this->hasMany(LaboratoryRecord::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function laboratoryRequests(): HasMany
    {
        return $this->hasMany(LaboratoryRequest::class);
    }

    public function medicalCertificateOutPatients(): HasMany
    {
        return $this->hasMany(MedicalCertificateOutPatient::class);
    }

    public function medicalCertificateInPatients(): HasMany
    {
        return $this->hasMany(MedicalCertificateInPatient::class);
    }

    public function referralForms(): HasMany
    {
        return $this->hasMany(ReferralForm::class);
    }

    public function admittingOrders(): HasMany
    {
        return $this->hasMany(AdmittingOrder::class);
    }

    public function procedureForms(): HasMany
    {
        return $this->hasMany(ProcedureForm::class);
    }

    public function operativeTechniques(): HasMany
    {
        return $this->hasMany(OperativeTechnique::class);
    }

    public function medicalClearances(): HasMany
    {
        return $this->hasMany(MedicalClearance::class);
    }

    public function clinicalAbstracts(): HasMany
    {
        return $this->hasMany(ClinicalAbstract::class);
    }

    public function billings(): HasMany
    {
        return $this->hasMany(Billing::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
