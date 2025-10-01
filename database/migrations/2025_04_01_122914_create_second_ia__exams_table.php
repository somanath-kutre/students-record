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
        Schema::create('second_ia__exams', function (Blueprint $table) {
            $table->id();
            $table->string('regno')->unique();
            $table->string('name');
            $table->integer('marks1')->nullable();
            $table->integer('marks2')->nullable();
            $table->integer('marks3')->nullable();
            $table->integer('marks4')->nullable();
            $table->integer('marks5')->nullable();
            $table->integer('marks6')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_ia__exams');
    }
};
