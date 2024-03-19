<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicalAbstract extends Model
{
    use HasFactory;

    protected $fillable = [
        'abstract_number',
        'date_of_admission',
        'date_of_discharge',
        'attending_physician',
        'chief_complaint',
        'admitting_diagnosis',
        'medical_history',
        'physical_findings',
        'laboratory_and_diagnostic_findings',
        'medications',
        'final_diagnosis',
        'final_disposition',
        'physician',
        'license_number',
        'ptr'
    ];

    protected function casts(): array
    {
        return [
            'date_of_admission' => 'date',
            'date_of_discharge' => 'date'
        ];
    }


    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
