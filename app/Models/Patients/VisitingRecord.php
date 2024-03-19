<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitingRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'visit_number',
        'visit_date',
        'next_visit',
        'subjective',
        'objective',
        'assessment',
        'plan',
        'remarks'
    ];

    protected function casts(): array 
    {
        return [
            'visit_date' => 'date',
            'next_visit' => 'date'
        ];
    } 

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
