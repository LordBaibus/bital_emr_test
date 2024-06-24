<?php

namespace App\Models\Patients;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Billing extends Model
{
    use HasFactory;

    protected $fillable = [
        'billing_number',
        'date_of_transaction',
        'clinic',
        'particulars',
        'diagnosis',
        'remarks',
        'attending_physician'
    ];

    protected function casts(): array
    {
        return [
            'date_of_transaction' => 'date',
            'particulars' => 'array'
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
