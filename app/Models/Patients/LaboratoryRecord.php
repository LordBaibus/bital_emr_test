<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaboratoryRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_number',
        'entry_date',
        'result',
        'laboratory_image'
    ];

    protected function casts(): array
    {
        return [
            'entry_date' => 'date'
        ];        
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
