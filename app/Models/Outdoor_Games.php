<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\HasFactory;

class Outdoor_Games extends Model
{
    use HasFactory;
    protected $table = 'outdoor_games';
    
    protected $fillable=['regno','name','cricket','football','vollyball','hand_ball','hundred','four_hundred','sexteen_hundred','relay'];
}
