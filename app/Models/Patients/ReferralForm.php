<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReferralForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'referral_number',
        'date_of_referral',
        'name_of_doctor',
        'specialty_of_doctor',
        'symptoms',
        'impression',
        'remarks',
        'physician',
        'license',
        'ptr'
    ];

    protected function casts(): array
    {
        return [
            'date_of_referral' => 'date'
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
