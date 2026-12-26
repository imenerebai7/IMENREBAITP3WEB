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
        Schema::create('film_statistics', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('film_id')->unique()->constrained();
            $table->decimal('average_score', 8, 4);
            $table->unsignedInteger('votes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('film_statistics');
    }
};
