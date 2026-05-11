<?php

namespace App\Models\References;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Remarksmedication extends Model
{
    use HasFactory;
    protected $table = 'remarksmedication'; // Ensure this matches your actual table name


    protected $fillable = [
        'name',
        'description',
   
    ];
}
