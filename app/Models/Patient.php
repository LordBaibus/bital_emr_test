<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function visitingRecords(): HasMany
    {
        return $this->hasMany(VIsitingRecord::class);
    }

    public function medicalCertificateOutPatient(): HasMany
    {
        return $this->hasMany(MedicalCertificateOutPatient::class);
    }

}
