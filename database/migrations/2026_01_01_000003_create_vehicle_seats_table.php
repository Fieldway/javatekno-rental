<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')
                ->constrained('vehicles')
                ->cascadeOnDelete();
            $table->string('seat_number', 10); // Contoh: 1A, 1B, 2A
            $table->unsignedTinyInteger('row_number')->nullable(); // Opsional untuk layout UI kursi
            $table->unsignedTinyInteger('column_number')->nullable();
            $table->string('seat_type', 20)->default('standard'); // standard, vip, driver
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['vehicle_id', 'seat_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_seats');
    }
};
