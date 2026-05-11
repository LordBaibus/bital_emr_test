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
        'packages',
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
            'packages' => 'array',
            'hematology' => 'array',
            'chemistry' => 'array',
            'imaging_studies' => 'array',
            'renal_function_test' => 'array',
            'urine_exam' => 'array',
        
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
