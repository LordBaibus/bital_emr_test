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
        'hematology',
        'chemistry',
        'imaging_studies',
        'renal_function_test',
        'urine_exam',
        'therapeutic',
        'iv_fluid',
        'oral_medications',
        'doctor_referral',
        'emergency_dialysis',
        'anticoagulant',
        'lowflux_dialyzer',
        'hiflux_dialyzer',
        'comanagement'
    ];

    protected function casts(): array
    {
        return [
            'date_created' => 'date',
            'hematology' => 'array',
            'chemistry' => 'array',
            'imaging_studies' => 'array',
            'renal_function_test' => 'array',
            'urine_exam' => 'array',
            'therapeutic' => 'array',
            'iv_fluid' => 'array',
            'oral_medications' => 'array',
            'doctor_referral' => 'array',
            'emergency_dialysis' => 'array',
            'anticoagulant' => 'array',
            'lowflux_dialyzer' => 'array',
            'hiflux_dialyzer' => 'array',
            'comanagement' => 'array'
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
