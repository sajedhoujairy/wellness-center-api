<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WellnessProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'duration', 'price'
    ];
}
