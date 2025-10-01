<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Final_exam extends Model
{
    use HasFactory;

    protected $table = '_final_exam'; // Ensure it matches the database table

    protected $fillable = [
        'regno', 'name', 'marks1', 'marks2', 'marks3', 'marks4', 'marks5', 'marks6'
    ];
}
