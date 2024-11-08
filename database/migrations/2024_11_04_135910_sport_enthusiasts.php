<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sport_enthusiasts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->string('fullname');
            $table->string('phone')->nullable();
            $table->string('date_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('preferred_sport')->nullable(); // Expertise
            $table->text('address')->nullable(); 
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sport_enthusiasts');
    }
};
