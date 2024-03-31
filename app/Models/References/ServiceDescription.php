<?php

namespace App\Models\References;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceDescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'remarks'
    ];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
