<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            // rental = hanya sewa harian, travel = hanya travel/taxi, both = keduanya
            $table->string('service_mode', 20)->default('rental')->after('vehicle_type');
            $table->decimal('travel_price', 12, 2)->nullable()->after('base_price');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->string('pickup_time', 10)->nullable()->after('start_date');
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn(['service_mode', 'travel_price']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['pickup_time']);
        });
    }
};
