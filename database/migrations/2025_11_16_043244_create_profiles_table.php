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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            
            $table->date('date_of_birth')->nullable();
            $table->time('time_of_birth')->nullable();
            $table->string('place_of_birth')->nullable();
            
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('image')->nullable();

            $table->string('city')->nullable();
            $table->string('address')->nullable();

            $table->string('father')->nullable();
            $table->string('mother')->nullable();

            $table->string('maternal')->nullable();

            $table->foreignId('rashi_id')->nullable()->constrained('rashis');
            $table->foreignId('nakshtra_id')->nullable()->constrained('nakshtras');
            $table->foreignId('nadi_id')->nullable()->constrained('nadis');
            $table->boolean('is_manglik')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
