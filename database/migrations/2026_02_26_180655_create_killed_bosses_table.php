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
        Schema::create('killed_bosses', function (Blueprint $table) {
            $table->id();
            $table->string('channel');
            $table->string('boss');
            $table->timestamps();

            // Ensures only one entry per channel/boss combination
            $table->unique(['channel', 'boss']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('killed_bosses');
    }
};
