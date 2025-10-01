<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('question_papers', function (Blueprint $table) {
            $table->id();
            $table->string('file_name');
            $table->string('strem');
            $table->string('pdf_file_1');
            $table->string('pdf_file_2');
            $table->string('pdf_file_3');
            $table->string('pdf_file_4');
            $table->string('pdf_file_5');
            $table->string('pdf_file_6');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_papers');
    }
};
