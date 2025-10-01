<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class subjects extends Model
{
    protected $table = 'subjects'; // Ensure this matches the migration table name

    protected $fillable = ['regno', 'strem', 'subject1', 'subject2','subject3','subject4','subject5','subject6'];
}
