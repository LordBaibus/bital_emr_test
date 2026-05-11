<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdmittingOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'date_created',
        'admission',
        'diet',
        'monitor',
        'iv_fluid',
        'hematology',
        'chemistry',
        'imaging_studies',
        'microscopy',
        'others',
        'second_others',
        'medications',
        'medicationremark',
        'oxygenation',
        'procedures',
        'referral_for_consult',
        'referral_for_comanagement'
    ];

    protected function casts(): array
    {
        return [
            'date_created' => 'date',
            'diet' => 'array',
            'monitor' => 'array',
            'iv_fluid' => 'array',
            'medications' => 'array',
            'medicationremark' => 'array',
            'chemistry' => 'array',
            'hematology' => 'array',
            'chemistry' => 'array',
            'imaging_studies' => 'array',
            'microscopy' => 'array',
            'others' => 'array',
            'second_others' => 'array',
            'medications' => 'array',
            'oxygenation' => 'array',
            'procedures' => 'array',
            'referral_for_consult' => 'array',
            'referral_for_comanagement' => 'array',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
