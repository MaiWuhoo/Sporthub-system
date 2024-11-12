<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            $table->uuid('id')->primary();// UUID untuk ID utama
            $table->uuid('sport_organizer_id');// Relasi ke sport organizer
            $table->string('event_host', 255);// Nama komunitas penyelenggara
            $table->string('event_name', 255);// Nama event
            $table->date('date_of_event');// Tanggal event dimulai
            $table->time('start_time'); // Waktu mulai event
            $table->time('end_time'); // Waktu selesai event
            $table->integer('max_participants')->default(0); // Number of participants
            $table->decimal('fee', 10, 2)->default(0.00); // Biaya event
            $table->string('sport_type', 100); // Jenis cabang olahraga
            $table->decimal('location_lat', 9, 6)->nullable(); // Koordinat latitude
            $table->decimal('location_lng', 9, 6)->nullable(); // Koordinat longitude
            $table->text('description')->nullable(); // Deskripsi event
            $table->string('event_photo')->nullable(); // Path gambar/banner event
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('sport_organizer_id')->references('id')->on('sport_organizers')->onDelete('cascade');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
