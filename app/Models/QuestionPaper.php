<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuestionPaper extends Model
{
    use HasFactory;

    protected $table ='question_papers';

    protected $fillable = ['file_name', 'strem','pdf_file_1','pdf_file_2','pdf_file_3','pdf_file_4','pdf_file_5','pdf_file_6'];
}
