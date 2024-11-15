<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('sport_organizer_id');
            $table->string('event_host', 255);
            $table->string('event_name', 255);
            $table->string('date_of_event')->nullable();
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('max_participants')->default(0);
            $table->decimal('fee', 10, 2)->default(0.00);
            $table->string('sport_type', 100);
            $table->string('address');
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->text('description')->nullable();
            $table->string('event_photo')->nullable();
            $table->char('event_verify', 1)->default('N'); // ('V' untuk verify, 'N' untuk not verify, dan 'R' untuk rejected).
            $table->boolean('is_delete')->default(false);
            $table->timestamps();

            $table->foreign('sport_organizer_id')->references('id')->on('sport_organizers')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('events');
    }
};
