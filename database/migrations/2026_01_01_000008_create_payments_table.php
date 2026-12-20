<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();
            $table->string('payment_method', 30); // manual_transfer, midtrans_sandbox, xendit_sandbox
            $table->string('payment_reference', 100)->nullable()->unique(); // Order ID / ref gateway
            $table->decimal('amount', 12, 2);
            $table->string('proof_image_path')->nullable(); // Bukti transfer manual
            $table->string('payment_status', 20)->default('pending'); // pending, waiting_verification, verified, rejected, expired
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['booking_id', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
