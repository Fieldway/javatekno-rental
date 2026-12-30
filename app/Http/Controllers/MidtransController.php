<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    /**
     * Endpoint webhook / Notification URL yang dipanggil otomatis oleh server Midtrans.
     * Route: POST /api/v1/midtrans/notification
     */
    public function notification(Request $request, MidtransService $midtrans): JsonResponse
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');

        if (!$midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $payment = $midtrans->applyStatusPayload($request->all());
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        return response()->json([
            'message' => 'OK',
            'payment_status' => $payment->payment_status,
        ]);
    }

    /**
     * Sinkronisasi status langsung ke Midtrans API (solusi praktis saat uji di localhost).
     * Route: POST /bookings/{booking:booking_code}/midtrans/sync
     */
    public function syncStatus(Request $request, Booking $booking, MidtransService $midtrans): RedirectResponse
    {
        $verifiedCodes = $request->session()->get('verified_bookings', []);
        if (!in_array($booking->booking_code, $verifiedCodes, true)) {
            abort(403, 'Akses ditolak. Verifikasi pesanan Anda terlebih dahulu.');
        }

        $payment = $booking->latestPayment;
        abort_if(!$payment, 404);

        if ($payment->payment_status === 'verified') {
            return back()->with('success', 'Pembayaran sudah terverifikasi lunas.');
        }

        $statusData = $midtrans->fetchTransactionStatus((string) $payment->payment_reference);
        if (!$statusData) {
            return back()->withErrors([
                'midtrans' => 'Status transaksi belum ditemukan di Midtrans. Pastikan Anda sudah memilih metode bayar di popup Midtrans.',
            ]);
        }

        $updated = $midtrans->applyStatusPayload($statusData);
        if ($updated && $updated->payment_status === 'verified') {
            return back()->with('success', 'Pembayaran berhasil diverifikasi otomatis oleh Midtrans! Pesanan Anda telah dikonfirmasi.');
        }

        $trxStatus = strtoupper((string) ($statusData['transaction_status'] ?? 'UNKNOWN'));
        return back()->with('success', 'Status terbaru dari Midtrans: ' . $trxStatus . '.');
    }
}
