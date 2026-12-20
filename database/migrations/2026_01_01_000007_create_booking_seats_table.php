<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();
            $table->foreignId('schedule_id')
                ->constrained('schedules')
                ->restrictOnDelete();
            $table->foreignId('vehicle_seat_id')
                ->constrained('vehicle_seats')
                ->restrictOnDelete();
            $table->decimal('seat_price', 12, 2);
            $table->boolean('is_active')->default(true); // Set false jika booking dibatalkan/ditolak
            $table->timestamps();

            $table->index(['schedule_id', 'is_active']);
        });

        // PostgreSQL partial unique index:
        // Satu kursi pada jadwal yang sama tidak bisa dipesan dua kali selama is_active = true,
        // tapi otomatis bisa dipilih lagi jika pesanan sebelumnya dibatalkan (is_active = false).
        if (DB::getDriverName() === 'pgsql') {
            DB::statement(
                'CREATE UNIQUE INDEX booking_seats_active_unique ON booking_seats (schedule_id, vehicle_seat_id) WHERE is_active = true'
            );
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS booking_seats_active_unique');
        }

        Schema::dropIfExists('booking_seats');
    }
};
