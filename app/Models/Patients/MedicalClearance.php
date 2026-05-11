<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalClearance extends Model
{
    use HasFactory;

    protected $fillable = [
        'clearance_number',
        'date_of_clearance',
        'symptoms',
        'salient_features',
        'diagnosis',
        'recommendation',
        'physician',
        'license_number',
        'ptr',
        'others',
    ];

    protected function casts(): array
    {
        return [
            'date_of_clearance' => 'date'
        ];
    }

    public function recommendation(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => $value ? explode(', ', $value) : []
        );
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
