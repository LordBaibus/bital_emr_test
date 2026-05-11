<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalCertificateOutPatient extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_number',
        'date_of_consult',
        'date_of_med',
        'diagnosis',
        'operation',
        'remarks',
        'disclaimer',
        'physician',
        'license_number',
        'ptr'
    ];

    protected function casts(): array
    {
        return [
            'date_of_consult' => 'date'
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
