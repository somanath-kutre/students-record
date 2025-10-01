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
        Schema::create('_final_exam', function (Blueprint $table) {
            $table->id();
            $table->string('regno');
            $table->string('name');
            $table->integer('marks1');
            $table->integer('marks2');
            $table->integer('marks3');
            $table->integer('marks4');
            $table->integer('marks5');
            $table->integer('marks6');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_final_exam');
    }
};
