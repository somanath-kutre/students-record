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
        Schema::create('outdoor_games', function (Blueprint $table) {
            $table->id();
            $table->string('regno');
            $table->string('name');
            $table->string('cricket');
            $table->string('football');
            $table->string('vollyball');
            $table->string('hand_ball');
            $table->string('hundred');
            $table->string('four_hundred');
            $table->string('sexteen_hundred');
            $table->string('relay');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outdoor_games');
    }
};
