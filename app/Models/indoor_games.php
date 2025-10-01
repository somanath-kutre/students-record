<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class indoor_games extends Model
{
    use hasfactory;
    protected $table = 'indoor_games';
    
    protected $fillable=['regno','name','chess','carrom','tt','Ludo'];
}
