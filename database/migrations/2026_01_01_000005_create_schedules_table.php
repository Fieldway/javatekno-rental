<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')
                ->constrained('vehicles')
                ->restrictOnDelete();
            $table->foreignId('route_id')
                ->constrained('routes')
                ->restrictOnDelete();
            $table->timestamp('departure_at');
            $table->timestamp('arrival_at')->nullable();
            $table->decimal('price_per_seat', 12, 2);
            $table->string('status', 20)->default('scheduled'); // scheduled, departed, completed, cancelled
            $table->timestamps();

            // Mencegah satu bus dipakai pada waktu keberangkatan yang sama persis
            $table->unique(['vehicle_id', 'departure_at']);
            $table->index(['route_id', 'departure_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
