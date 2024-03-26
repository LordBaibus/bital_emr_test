<?php

namespace App\Models\References;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_number',
        'amount',
        'notes'
    ];

    public function ServiceDescription(): BelongsTo
    {
        return $this->belongsTo(ServiceDescription::class);
    }
}
