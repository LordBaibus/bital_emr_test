<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'stamp_information',
        'logo1_image',
        'logo2_image',
        'header_report',
    ];

    protected function casts(): array
    {
        return [
            'stamp_information' => 'array',
            'header_report' => 'array'
        ];
    }
}
