<?php

namespace App\Models\Patients;

use App\Casts\TimeCast;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperativeTechnique extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_number',
        'surgeon',
        'first_assistant_surgeon',
        'second_assistant_surgeon',
        'anesthesiologist',
        'anesthesia',
        'anesthesia_started',
        'anesthesia_ended',
        'scrub_nurse',
        'circulating_nurse',
        'operation_started',
        'operation_ended',
        'initial_operative_diagnosis',
        'final_operative_diagnosis',
        'operation_performed',
        'specimen',
        'histopath',
        'operative_technique_and_findings',
        'date_performed',
        'option'
    ];

    protected function casts(): array
    {
        return [
            'anesthesia_started' => TimeCast::class,
            'anesthesia_ended' => TimeCast::class,
            'operation_started' => TimeCast::class,
            'operation_ended' => TimeCast::class,
            'date_performed' => 'date'
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
