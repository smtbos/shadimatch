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
        Schema::create('guns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('male_rashi_id')->constrained('rashis');
            $table->foreignId('male_nakshtra_id')->constrained('nakshtras');
            $table->foreignId('female_rashi_id')->constrained('rashis');
            $table->foreignId('female_nakshtra_id')->constrained('nakshtras');
            $table->integer('gun');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guns');
    }
};
