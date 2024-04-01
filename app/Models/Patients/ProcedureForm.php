<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcedureForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'procedure_number',
        'type_of_procedure',
        'date',
        'attending_physician',
        'indication',
        'findings',
        'diagnosis',
        'medications',
        'images',
        'name_of_doctor'
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date'
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
