<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Daftar Metode Pembayaran
    |--------------------------------------------------------------------------
    | - midtrans_sandbox: verifikasi otomatis lewat Midtrans Snap (Sandbox/Production).
    | - bca_transfer / mandiri_transfer / bri_transfer / qris: mode manual (upload bukti).
    */
    'methods' => [
        'midtrans_sandbox' => [
            'label' => 'Midtrans (VA, QRIS, E-Wallet, Kartu)',
            'short' => 'Midtrans',
            'type' => 'gateway',
            'instructions' => [
                'Klik tombol Bayar Sekarang (Midtrans Sandbox).',
                'Pilih channel pembayaran (BCA/BNI/BRI/Mandiri VA, QRIS, GoPay, dll.).',
                'Selesaikan pembayaran di Simulator Midtrans Sandbox.',
                'Status pesanan akan berubah menjadi Lunas & Confirmed secara otomatis.',
            ],
        ],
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
            'label' => 'QRIS (Manual / Upload Bukti)',
            'short' => 'QRIS',
            'type' => 'qris',
            'merchant_name' => 'JAVATEKNO RENTAL (SIMULASI)',
            'nmid' => 'ID1020000000000',
            'qris_image_url' => null,
            'instructions' => [
                'Buka aplikasi pembayaran yang mendukung QRIS (GoPay, OVO, DANA, ShopeePay, atau Mobile Banking).',
                'Pindai QR Code yang tampil di layar.',
                'Pastikan nama merchant dan nominal sesuai total tagihan.',
                'Selesaikan pembayaran lalu unggah tangkapan layar bukti berhasil di bawah.',
            ],
        ],
    ],
];
