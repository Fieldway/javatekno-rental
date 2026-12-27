<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Daftar Metode Pembayaran (Mode Simulasi / Testing)
    |--------------------------------------------------------------------------
    | Ubah nomor rekening, nama pemilik, atau qris_image_url sesuai kebutuhan.
    | Untuk QRIS asli, cukup isi 'qris_image_url' dengan path/URL gambar QRIS Anda.
    */
    'methods' => [
        'bca_transfer' => [
            'label' => 'Transfer Bank BCA',
            'short' => 'BCA',
            'type' => 'bank_transfer',
            'bank_name' => 'Bank Central Asia (BCA)',
            'account_number' => '1234567890',
            'account_name' => 'JavaTekno Rental (Simulasi)',
            'instructions' => [
                'Buka BCA Mobile, myBCA, KlikBCA, atau ATM BCA.',
                'Pilih menu Transfer ke Rekening BCA.',
                'Masukkan nomor rekening dan nominal sesuai total tagihan.',
                'Simpan bukti transfer lalu unggah pada form di bawah.',
            ],
        ],
        'mandiri_transfer' => [
            'label' => 'Transfer Bank Mandiri',
            'short' => 'Mandiri',
            'type' => 'bank_transfer',
            'bank_name' => 'Bank Mandiri',
            'account_number' => '1370012345678',
            'account_name' => 'JavaTekno Rental (Simulasi)',
            'instructions' => [
                'Buka aplikasi Livin by Mandiri atau ATM Mandiri.',
                'Pilih menu Transfer ke sesama rekening Mandiri.',
                'Masukkan nomor rekening dan nominal sesuai total tagihan.',
                'Simpan bukti transfer lalu unggah pada form di bawah.',
            ],
        ],
        'bri_transfer' => [
            'label' => 'Transfer Bank BRI',
            'short' => 'BRI',
            'type' => 'bank_transfer',
            'bank_name' => 'Bank Rakyat Indonesia (BRI)',
            'account_number' => '012301000123501',
            'account_name' => 'JavaTekno Rental (Simulasi)',
            'instructions' => [
                'Buka aplikasi BRImo atau ATM BRI.',
                'Pilih menu Transfer ke rekening BRI.',
                'Masukkan nomor rekening dan nominal sesuai total tagihan.',
                'Simpan bukti transfer lalu unggah pada form di bawah.',
            ],
        ],
        'qris' => [
            'label' => 'QRIS (E-Wallet & Mobile Banking)',
            'short' => 'QRIS',
            'type' => 'qris',
            'merchant_name' => 'JAVATEKNO RENTAL (SIMULASI)',
            'nmid' => 'ID1020000000000',
            'qris_image_url' => null, // Isi URL/path jika sudah punya gambar QRIS merchant asli
            'instructions' => [
                'Buka aplikasi pembayaran yang mendukung QRIS (GoPay, OVO, DANA, ShopeePay, atau Mobile Banking).',
                'Pindai QR Code yang tampil di layar.',
                'Pastikan nama merchant dan nominal sesuai total tagihan.',
                'Selesaikan pembayaran lalu unggah tangkapan layar bukti berhasil di bawah.',
            ],
        ],
    ],
];
