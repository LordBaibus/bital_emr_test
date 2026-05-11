<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tabulated extends Model
{
    use HasFactory;
    protected $table = 'tabulated_list'; // Ensure this matches your actual table name
    protected $fillable = [
        'category',
        'list',
        'dosage',
   
    ];
}
