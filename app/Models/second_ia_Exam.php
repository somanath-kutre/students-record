<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class second_ia_Exam extends Model
{
    use HasFactory;
    protected $table = 'second_ia__Exams';

    protected $fillable = [
        'regno',
        'name',
        'marks1',
        'marks2',
        'marks3',
        'marks4',
        'marks5',
        'marks6'
    ];
}
