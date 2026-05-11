<?php

namespace App\Models\References;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laboratory extends Model
{
    use HasFactory;
    protected $table = 'laboratory-packages'; // Ensure this matches your actual table name
    protected $fillable = [
        'name',
        'description',
        'status',
   
    ];
}
