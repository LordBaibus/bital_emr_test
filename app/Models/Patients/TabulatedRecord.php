<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TabulatedRecord extends Model
{
    use HasFactory;
    
    protected $table = 'tabulated'; // Ensure this matches your actual table name
    
    protected $fillable = [
        'record_number',
        'list',
        'dosage',
        'result_of_tabulated',
        'date_of_tabulated',

    
    ];

    // protected $casts = [ // Corrected the method to be a property
    //     'entry_date' => 'datetime',
    // ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}