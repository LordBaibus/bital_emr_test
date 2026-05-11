<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalCertificateInPatient extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_number',
        'date_of_admission',
        'date_of_discharge',
        'diagnosis',
        'confine',
        'operation',
        'remarks',
        'disclaimer',
        'attending_physician',
        'license',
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
