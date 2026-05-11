<?php

namespace App\Models\References;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clearance extends Model
{
    use HasFactory;
    protected $table = 'clearance'; // Ensure this matches your actual table name

    protected $fillable = [
        'name',
        'description',
   
    ];
}
