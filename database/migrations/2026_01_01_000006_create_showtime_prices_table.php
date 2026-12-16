<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('showtime_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('showtime_id')->constrained('showtimes')->cascadeOnDelete();
            $table->string('seat_type', 20);
            $table->unsignedInteger('price');
            $table->timestamps();

            $table->unique(['showtime_id', 'seat_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('showtime_prices');
    }
};
