<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MidtransService
{
    public function isConfigured(): bool
    {
        return !empty(config('services.midtrans.server_key'))
            && !empty(config('services.midtrans.client_key'));
    }

    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function snapJsUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function snapApiUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function coreApiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Membuat Snap Token baru untuk pembayaran Midtrans (atau memakai token yang sudah tersimpan).
     *
     * @return array{token: ?string, order_id: ?string, error: ?string}
     */
    public function getOrCreateSnapToken(Booking $booking, Payment $payment): array
    {
        if (!$this->isConfigured()) {
            return [
                'token' => null,
                'order_id' => $payment->payment_reference,
                'error' => 'Kunci MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY belum diisi di file .env.',
            ];
        }

        if (!empty($payment->snap_token) && $payment->payment_status === 'pending') {
            return [
                'token' => $payment->snap_token,
                'order_id' => $payment->payment_reference,
                'error' => null,
            ];
        }

        $grossAmount = (int) round((float) $booking->total_amount);
        if ($grossAmount <= 0) {
            return [
                'token' => null,
                'order_id' => $payment->payment_reference,
                'error' => 'Total tagihan harus lebih dari Rp 0 untuk diproses lewat Midtrans.',
            ];
        }

        $orderId = $booking->booking_code . '-' . strtoupper(Str::random(4));
        $itemName = Str::limit('Sewa ' . ($booking->vehicle->name ?? 'Armada') . ' (' . $booking->booking_code . ')', 50, '');

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => array_filter([
                'first_name' => Str::limit($booking->customer_name, 50, ''),
                'email' => $booking->customer_email ?: null,
                'phone' => $booking->customer_whatsapp,
            ]),
            'item_details' => [
                [
                    'id' => 'BOOKING-' . $booking->id,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => $itemName,
                ],
            ],
        ];

        try {
            $response = Http::withBasicAuth(config('services.midtrans.server_key'), '')
                ->acceptJson()
                ->timeout(15)
                ->post($this->snapApiUrl(), $payload);

            if (!$response->successful()) {
                $msg = $response->json('error_messages.0') ?? ('HTTP ' . $response->status());
                return [
                    'token' => null,
                    'order_id' => null,
                    'error' => 'Gagal membuat transaksi Midtrans: ' . $msg,
                ];
            }

            $token = $response->json('token');
            if (empty($token)) {
                return [
                    'token' => null,
                    'order_id' => null,
                    'error' => 'Respons Midtrans tidak berisi Snap token.',
                ];
            }

            $payment->update([
                'payment_reference' => $orderId,
                'snap_token' => $token,
                'payment_status' => 'pending',
                'gateway_status' => 'pending',
            ]);

            return [
                'token' => $token,
                'order_id' => $orderId,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'token' => null,
                'order_id' => null,
                'error' => 'Tidak dapat terhubung ke server Midtrans: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Mengecek status transaksi langsung ke API Midtrans (berguna untuk localhost tanpa webhook).
     */
    public function fetchTransactionStatus(string $orderId): ?array
    {
        if (!$this->isConfigured() || $orderId === '') {
            return null;
        }

        try {
            $response = Http::withBasicAuth(config('services.midtrans.server_key'), '')
                ->acceptJson()
                ->timeout(15)
                ->get($this->coreApiBaseUrl() . '/' . urlencode($orderId) . '/status');

            if (!$response->successful()) {
                return null;
            }

            return $response->json();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Validasi signature SHA-512 dari webhook Midtrans.
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = (string) config('services.midtrans.server_key', '');
        if ($serverKey === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        return hash_equals($expected, $signatureKey);
    }

    /**
     * Menerapkan perubahan status dari Midtrans (baik dari webhook maupun sync manual).
     */
    public function applyStatusPayload(array $payload): ?Payment
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $transactionStatus = strtolower((string) ($payload['transaction_status'] ?? ''));
        $fraudStatus = strtolower((string) ($payload['fraud_status'] ?? ''));

        if ($orderId === '' || $transactionStatus === '') {
            return null;
        }

        return DB::transaction(function () use ($orderId, $transactionStatus, $fraudStatus) {
            $payment = Payment::with('booking')
                ->where('payment_reference', $orderId)
                ->lockForUpdate()
                ->first();

            if (!$payment || !$payment->booking) {
                return null;
            }

            $booking = $payment->booking;

            // Jangan turunkan status jika sudah terverifikasi lunas
            if ($payment->payment_status === 'verified') {
                return $payment;
            }

            if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
                $payment->update([
                    'payment_status' => 'verified',
                    'gateway_status' => $transactionStatus,
                    'paid_at' => $payment->paid_at ?? now(),
                    'verified_at' => now(),
                ]);

                if ($booking->booking_status === 'pending') {
                    $booking->update(['booking_status' => 'confirmed']);
                }
            } elseif ($transactionStatus === 'pending') {
                $payment->update([
                    'payment_status' => 'pending',
                    'gateway_status' => 'pending',
                ]);
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'], true)) {
                $payment->update([
                    'payment_status' => $transactionStatus === 'deny' ? 'rejected' : 'expired',
                    'gateway_status' => $transactionStatus,
                    'rejection_reason' => 'Transaksi Midtrans berstatus: ' . strtoupper($transactionStatus),
                ]);

                if ($booking->booking_status === 'pending') {
                    $booking->update(['booking_status' => 'cancelled']);
                    // Buka kembali kursi bus jika booking dibatalkan/kedaluwarsa
                    BookingSeat::where('booking_id', $booking->id)->update(['is_active' => false]);
                }
            } else {
                $payment->update([
                    'gateway_status' => $transactionStatus,
                ]);
            }

            return $payment->fresh('booking');
        });
    }
}
