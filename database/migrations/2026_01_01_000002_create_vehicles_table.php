<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_category_id')
                ->constrained('service_categories')
                ->restrictOnDelete();
            $table->string('name'); // Contoh: Toyota Avanza Veloz, Mercedes-Benz Jetbus 5
            $table->string('slug')->unique();
            $table->string('plate_number', 30)->unique();
            $table->string('vehicle_type', 20); // 'car' atau 'bus'
            $table->unsignedSmallInteger('capacity');
            $table->json('facilities')->nullable(); // Contoh: ["AC", "WiFi", "Reclining Seat"]
            $table->decimal('base_price', 12, 2); // Mobil: per hari | Bus: harga default per kursi
            $table->string('photo_path')->nullable();
            $table->text('description')->nullable();
            $table->string('status', 20)->default('available'); // available, maintenance, inactive
            $table->timestamps();

            $table->index(['vehicle_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
