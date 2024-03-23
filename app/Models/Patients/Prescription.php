<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescription_number',
        'date_prescribed',
        'appointment_date',
        'medication',
        'quantity',
        'am',
        'nn',
        'pm',
        'bedtime',
        'remarks'
    ];

    protected function casts(): array
    {
        return [
            'date_prescribed' => 'date',
            'appointment_date' => 'date',
            'medication' => 'array',
            'quantity' => 'array',
            'am' => 'array',
            'nn' => 'array',
            'pm' => 'array',
            'bedtime' => 'array',
            'remarks' => 'array'
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
