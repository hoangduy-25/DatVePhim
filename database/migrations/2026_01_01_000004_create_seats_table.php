<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('row_label', 5);
            $table->unsignedTinyInteger('col_number');
            $table->string('seat_code', 10);
            $table->string('seat_type', 20)->default('standard');
            $table->string('pair_code', 15)->nullable();
            $table->boolean('is_broken')->default(false);
            $table->timestamps();

            $table->unique(['room_id', 'seat_code']);
            $table->index(['room_id', 'row_label', 'col_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
