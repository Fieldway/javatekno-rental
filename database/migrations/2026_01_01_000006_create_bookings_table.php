<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 32)->unique(); // Contoh: JT-20261220-AB12
            $table->string('booking_type', 20); // 'car' atau 'bus'

            $table->foreignId('vehicle_id')
                ->constrained('vehicles')
                ->restrictOnDelete();
            $table->foreignId('schedule_id')
                ->nullable() // Null untuk pemesanan mobil, wajib terisi untuk bus
                ->constrained('schedules')
                ->restrictOnDelete();

            // Data customer (tanpa wajib registrasi / login)
            $table->string('customer_name');
            $table->text('customer_ktp'); // Gunakan cast 'encrypted' di model Booking
            $table->string('customer_whatsapp', 30);
            $table->string('customer_email')->nullable();

            // Detail jadwal & lokasi
            $table->date('start_date'); // Mobil: tanggal mulai | Bus: tanggal berangkat
            $table->date('end_date')->nullable(); // Mobil: tanggal kembali
            $table->string('pickup_location');
            $table->string('dropoff_location');
            $table->unsignedSmallInteger('passenger_count')->default(1);

            // Keuangan & status transaksi
            $table->decimal('subtotal_amount', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->string('booking_status', 20)->default('pending'); // pending, confirmed, ongoing, completed, rejected, cancelled
            $table->text('notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('expires_at')->nullable(); // Batas waktu pembayaran
            $table->timestamps();

            $table->index(['booking_type', 'booking_status']);
            $table->index(['vehicle_id', 'start_date', 'end_date']);
            $table->index('customer_whatsapp');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
