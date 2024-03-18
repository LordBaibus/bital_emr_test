<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalCertificateOutPatient extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_number',
        'date_of_consult',
        'diagnosis',
        'operation',
        'remarks',
        'physician'
    ];

    protected function casts(): array
    {
        return [
            'physician => array'
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
