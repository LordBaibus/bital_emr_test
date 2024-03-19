<?php

namespace App\Models\Patients;

use App\Models\DocumentCount;
use Carbon\Carbon;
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
        return $this->hasMany(VIsitingRecord::class);
    }

    public function medicalCertificateOutPatients(): HasMany
    {
        return $this->hasMany(MedicalCertificateOutPatient::class);
    }

    public function clinicalAbstracts(): HasMany
    {
        return $this->hasMany(ClinicalAbstract::class);
    }

}
