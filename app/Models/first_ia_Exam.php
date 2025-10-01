<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class first_ia_Exam extends Model
{
    use HasFactory;
    protected $table = 'first_ia__exams';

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
