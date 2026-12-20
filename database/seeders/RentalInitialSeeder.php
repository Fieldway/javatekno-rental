<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RentalInitialSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin default (ganti password sebelum production!)
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@javatekno-rental.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '6281234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // 2. Kategori layanan
        DB::table('service_categories')->insertOrIgnore([
            [
                'name' => 'Sewa Mobil Harian',
                'slug' => 'sewa-mobil-harian',
                'vehicle_type' => 'car',
                'description' => 'Penyewaan mobil lepas kunci maupun dengan driver.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bus AKAP / Shuttle',
                'slug' => 'bus-akap-shuttle',
                'vehicle_type' => 'bus',
                'description' => 'Pemesanan tiket bus antar kota dengan pilihan nomor kursi.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $carCategoryId = DB::table('service_categories')->where('slug', 'sewa-mobil-harian')->value('id');
        $busCategoryId = DB::table('service_categories')->where('slug', 'bus-akap-shuttle')->value('id');

        // 3. Contoh kendaraan
        DB::table('vehicles')->insertOrIgnore([
            [
                'service_category_id' => $carCategoryId,
                'name' => 'Toyota Innova Zenix',
                'slug' => 'toyota-innova-zenix',
                'plate_number' => 'AE 1234 JT',
                'vehicle_type' => 'car',
                'capacity' => 7,
                'facilities' => json_encode(['AC', 'Audio Bluetooth', 'USB Charger']),
                'base_price' => 650000.00,
                'description' => 'MPV nyaman untuk keluarga dan perjalanan dinas.',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_category_id' => $busCategoryId,
                'name' => 'Mercedes-Benz Jetbus 5 Executive',
                'slug' => 'jetbus-5-executive',
                'plate_number' => 'AE 7777 JT',
                'vehicle_type' => 'bus',
                'capacity' => 12,
                'facilities' => json_encode(['AC', 'Reclining Seat', 'WiFi', 'Toilet', 'Charger']),
                'base_price' => 150000.00,
                'description' => 'Bus eksekutif konfigurasi kursi 2-2 (sample 12 kursi).',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 4. Kursi bus (12 kursi: 3 baris x 4 kolom)
        $busId = DB::table('vehicles')->where('slug', 'jetbus-5-executive')->value('id');
        $columns = ['A', 'B', 'C', 'D'];
        for ($row = 1; $row <= 3; $row++) {
            foreach ($columns as $idx => $col) {
                DB::table('vehicle_seats')->insertOrIgnore([
                    'vehicle_id' => $busId,
                    'seat_number' => $row . $col,
                    'row_number' => $row,
                    'column_number' => $idx + 1,
                    'seat_type' => 'standard',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 5. Rute & jadwal contoh
        DB::table('routes')->insertOrIgnore([
            'origin' => 'Ponorogo',
            'destination' => 'Surabaya',
            'estimated_duration_minutes' => 210,
            'distance_km' => 200.00,
            'notes' => 'Via Tol Madiun - Surabaya',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $routeId = DB::table('routes')
            ->where('origin', 'Ponorogo')
            ->where('destination', 'Surabaya')
            ->value('id');

        DB::table('schedules')->insertOrIgnore([
            'vehicle_id' => $busId,
            'route_id' => $routeId,
            'departure_at' => now()->addDays(2)->setTime(8, 0, 0),
            'arrival_at' => now()->addDays(2)->setTime(11, 30, 0),
            'price_per_seat' => 150000.00,
            'status' => 'scheduled',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 6. Template WhatsApp default
        DB::table('whatsapp_templates')->insertOrIgnore([
            [
                'code' => 'booking_created',
                'name' => 'Pesanan Dibuat',
                'body' => "Halo {nama}, pesanan Anda berhasil dibuat.
Kode Booking: {kode_booking}
Kendaraan: {kendaraan}
Total: Rp {total}
Silakan selesaikan pembayaran dan unggah bukti transfer.",
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'payment_verified',
                'name' => 'Pembayaran Terverifikasi',
                'body' => "Halo {nama}, pembayaran untuk kode booking {kode_booking} sebesar Rp {total} telah kami verifikasi.
Pesanan Anda untuk {kendaraan} sudah dikonfirmasi. Terima kasih!",
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'booking_rejected',
                'name' => 'Pesanan Ditolak',
                'body' => "Halo {nama}, mohon maaf pesanan dengan kode booking {kode_booking} belum dapat kami proses.
Catatan admin: {catatan}",
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
