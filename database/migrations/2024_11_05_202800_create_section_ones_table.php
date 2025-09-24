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
        Schema::create('section_ones', function (Blueprint $table) {
            $table->id();
            $table->string('about_us');
            $table->string('about_us_url');
            $table->string('online_selection');
            $table->string('online_selection_url');
            $table->string('contact');
            $table->string('contact_url');
            $table->string('whatsapp');
            $table->string('whatsapp_url');
            $table->string('its_time_for_dreams_to_come_true');
            $table->string('maldive');
            $table->string('find_the_best_tour');
            $table->string('image');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_ones');
    }
};
