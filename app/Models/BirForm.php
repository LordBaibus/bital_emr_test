<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BirForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'registered_name',
        'tin',
        'registered_address',
        'classification',
        'certificate_of_registration'
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(OwnerProfile::class);
    }
}
