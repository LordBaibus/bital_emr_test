<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaboratoryRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_number',
        'date_created',
        'hematology',
        'chemistry',
        'imaging_studies',
        'renal_function_test',
        'urine_exam',
        'diagnostic_date',
        'diagnostic_at',
        'instruction'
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
            'diagnostic_date' => 'date'
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
