<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class studentInfo extends Model
{
    use HasFactory;

    protected $table = 'student_info'; 

    protected $fillable = ['regno','name', 'email','dob','gender', 'phone','address'];
}
