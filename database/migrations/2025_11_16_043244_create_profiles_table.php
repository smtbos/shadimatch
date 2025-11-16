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
            $table->string('father_occupation')->nullable();
            $table->string('mother_occupation')->nullable();
            $table->string('father_contact')->nullable();
            $table->string('mother_contact')->nullable();

            $table->string('maternal')->nullable();

            $table->foreignId('rashi_id')->nullable()->constrained('rashis');
            $table->foreignId('nakshtra_id')->nullable()->constrained('nakshtras');
            $table->foreignId('nadi_id')->nullable()->constrained('nadis');
            $table->boolean('is_manglik')->nullable();

            $table->float('height_feet')->nullable()->comment('Height in feet');
            $table->float('height_inches')->nullable()->comment('Height in inches, max 11');
            $table->float('weight')->nullable()->comment('Weight in kg');

            $table->string('education')->nullable();
            $table->string('occupation')->nullable();

            $table->foreignId('status_id')->nullable()->constrained('statuses');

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
