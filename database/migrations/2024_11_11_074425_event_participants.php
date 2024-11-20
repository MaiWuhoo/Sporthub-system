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
        Schema::create('event_participants', function (Blueprint $table) {
            $table->uuid('id')->primary();                  // ID utama menggunakan UUID
            $table->uuid('event_id');                       // Relasi ke tabel events
            $table->uuid('sport_enthusiast_id');            // Relasi ke user dengan role sport_enthusiast
            $table->timestamp('joined_at')->nullable();     // Tanggal dan waktu saat bergabung
            // $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); // Status partisipasi
            $table->timestamps();
        
            // Foreign key constraints
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->foreign('sport_enthusiast_id')->references('id')->on('sport_enthusiasts')->onDelete('cascade');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_participants');
    }
};
