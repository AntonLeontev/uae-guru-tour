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
        Schema::create('section_threes', function (Blueprint $table) {
            $table->id();
            $table->text('section_two');
            $table->string('item_1');
            $table->string('item_1_description');
            $table->string('item_2');
            $table->string('item_2_description');
            $table->string('item_3');
            $table->string('item_3_description');
            $table->string('item_4');
            $table->string('item_4_description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_threes');
    }
};
