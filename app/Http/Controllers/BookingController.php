<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Payment;
use App\Models\Schedule;
use App\Models\Vehicle;
use App\Models\VehicleSeat;
use App\Models\Voucher;
use App\Services\MidtransService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Menyimpan pemesanan baru (tanpa login) dengan validasi keamanan & anti double-booking.
     * Mendukung 3 alur: 'bus' (per kursi + jadwal), 'car' (sewa harian), 'travel' (antar-jemput / taxi).
     */
    public function store(Request $request): RedirectResponse
    {
        $vehicle = Vehicle::findOrFail($request->input('vehicle_id'));
        abort_if($vehicle->status !== 'available', 404);

        $bookingMode = $request->input('booking_mode', 'rental');

        $rules = [
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'booking_mode' => ['nullable', 'in:rental,travel'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_ktp' => ['required', 'digits:16'],
            'customer_whatsapp' => ['required', 'regex:/^(08|628|\+628)[0-9]{7,13}$/'],
            'customer_email' => ['nullable', 'email', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
            'voucher_code' => ['nullable', 'string', 'max:40'],
            'payment_method' => ['required', Rule::in(array_keys(config('payment.methods')))],
            'captcha_answer' => [$this->turnstileEnabled() ? 'nullable' : 'required', 'integer'],
            'cf-turnstile-response' => [$this->turnstileEnabled() ? 'required' : 'nullable', 'string'],
        ];

        if ($vehicle->vehicle_type === 'bus') {
            $rules['schedule_id'] = ['required', 'exists:schedules,id'];
            $rules['seat_ids'] = ['required', 'array', 'min:1', 'max:10'];
            $rules['seat_ids.*'] = ['integer', 'distinct', 'exists:vehicle_seats,id'];
            $rules['pickup_location'] = ['nullable', 'string', 'max:200'];
            $rules['dropoff_location'] = ['nullable', 'string', 'max:200'];
        } elseif ($bookingMode === 'travel') {
            if (!$vehicle->supportsTravel()) {
                return back()->withInput()->withErrors(['booking' => 'Mobil ini hanya tersedia untuk sewa harian, tidak untuk travel.']);
            }
            $rules['start_date'] = ['required', 'date', 'after_or_equal:today'];
            $rules['pickup_time'] = ['required', 'date_format:H:i'];
            $rules['pickup_location'] = ['required', 'string', 'max:200'];
            $rules['dropoff_location'] = ['required', 'string', 'max:200'];
            $rules['passenger_count'] = ['required', 'integer', 'min:1', 'max:' . max(1, (int) $vehicle->capacity)];
        } else {
            if (!$vehicle->supportsRental()) {
                return back()->withInput()->withErrors(['booking' => 'Mobil ini hanya tersedia untuk layanan travel, tidak untuk sewa harian.']);
            }
            $rules['start_date'] = ['required', 'date', 'after_or_equal:today'];
            $rules['end_date'] = ['required', 'date', 'after_or_equal:start_date'];
            $rules['pickup_location'] = ['required', 'string', 'max:200'];
            $rules['dropoff_location'] = ['required', 'string', 'max:200'];
        }

        $validated = $request->validate($rules, [
            'customer_ktp.digits' => 'Nomor KTP harus tepat 16 digit angka.',
            'customer_whatsapp.regex' => 'Format nomor WhatsApp tidak valid (gunakan 08... atau 628...).',
            'seat_ids.required' => 'Pilih minimal 1 kursi bus terlebih dahulu.',
            'pickup_time.date_format' => 'Format jam jemput harus HH:MM (contoh: 08:30).',
            'passenger_count.max' => 'Jumlah penumpang melebihi kapasitas mobil (' . $vehicle->capacity . ' orang).',
        ]);

        if ($this->turnstileEnabled()) {
            $token = $validated['cf-turnstile-response'] ?? '';
            if (!$this->verifyTurnstile($token, $request->ip())) {
                return back()
                    ->withInput()
                    ->withErrors(['cf-turnstile-response' => 'Verifikasi Cloudflare Turnstile gagal atau kedaluwarsa. Silakan coba lagi.']);
            }
        } else {
            $expectedCaptcha = (int) $request->session()->pull('booking_captcha_answer', -1);
            if ((int) ($validated['captcha_answer'] ?? -2) !== $expectedCaptcha) {
                return back()
                    ->withInput()
                    ->withErrors(['captcha_answer' => 'Jawaban verifikasi anti-bot salah. Silakan coba lagi.']);
            }
        }

        $whatsapp = $this->normalizeWhatsapp($validated['customer_whatsapp']);

        try {
            $booking = DB::transaction(function () use ($vehicle, $validated, $whatsapp, $bookingMode) {
                $bookingCode = $this->generateBookingCode();

                if ($vehicle->vehicle_type === 'bus') {
                    $schedule = Schedule::with('route')
                        ->where('id', $validated['schedule_id'])
                        ->where('vehicle_id', $vehicle->id)
                        ->where('status', 'scheduled')
                        ->lockForUpdate()
                        ->firstOrFail();

                    $seats = VehicleSeat::where('vehicle_id', $vehicle->id)
                        ->whereIn('id', $validated['seat_ids'])
                        ->where('is_active', true)
                        ->get();

                    if ($seats->count() !== count($validated['seat_ids'])) {
                        throw new \RuntimeException('Beberapa kursi yang dipilih tidak valid untuk armada ini.');
                    }

                    $alreadyBooked = BookingSeat::where('schedule_id', $schedule->id)
                        ->whereIn('vehicle_seat_id', $seats->pluck('id'))
                        ->where('is_active', true)
                        ->exists();

                    if ($alreadyBooked) {
                        throw new \RuntimeException('Maaf, salah satu kursi baru saja dipesan pelanggan lain. Silakan pilih kursi lain.');
                    }

                    $seatCount = $seats->count();
                    $subtotalAmount = $seatCount * (float) $schedule->price_per_seat;
                    [$voucher, $discountAmount] = $this->applyVoucher($validated['voucher_code'] ?? null, $subtotalAmount);
                    $totalAmount = max($subtotalAmount - $discountAmount, 0);

                    $booking = Booking::create([
                        'booking_code' => $bookingCode,
                        'booking_type' => 'bus',
                        'vehicle_id' => $vehicle->id,
                        'schedule_id' => $schedule->id,
                        'voucher_id' => $voucher?->id,
                        'voucher_code' => $voucher?->code,
                        'customer_name' => $validated['customer_name'],
                        'customer_ktp' => $validated['customer_ktp'],
                        'customer_whatsapp' => $whatsapp,
                        'customer_email' => $validated['customer_email'] ?? null,
                        'start_date' => $schedule->departure_at->toDateString(),
                        'end_date' => $schedule->arrival_at?->toDateString() ?? $schedule->departure_at->toDateString(),
                        'pickup_location' => !empty($validated['pickup_location']) ? $validated['pickup_location'] : $schedule->route->origin,
                        'dropoff_location' => !empty($validated['dropoff_location']) ? $validated['dropoff_location'] : $schedule->route->destination,
                        'passenger_count' => $seatCount,
                        'subtotal_amount' => $subtotalAmount,
                        'discount_amount' => $discountAmount,
                        'total_amount' => $totalAmount,
                        'booking_status' => 'pending',
                        'notes' => $validated['notes'] ?? null,
                        'expires_at' => now()->addHours(24),
                    ]);

                    foreach ($seats as $seat) {
                        BookingSeat::create([
                            'booking_id' => $booking->id,
                            'schedule_id' => $schedule->id,
                            'vehicle_seat_id' => $seat->id,
                            'seat_price' => $schedule->price_per_seat,
                            'is_active' => true,
                        ]);
                    }
                } elseif ($bookingMode === 'travel') {
                    // Kunci baris kendaraan saat cek bentrok jadwal travel/sewa
                    Vehicle::where('id', $vehicle->id)->lockForUpdate()->first();

                    $tripDate = Carbon::parse($validated['start_date'])->startOfDay();
                    $pickupTime = $validated['pickup_time'];

                    // Bentrok jika mobil sedang disewa harian di tanggal tsb, atau sudah ada travel di tanggal & jam sama
                    $hasCarOverlap = Booking::where('vehicle_id', $vehicle->id)
                        ->where('booking_type', 'car')
                        ->whereIn('booking_status', ['pending', 'confirmed', 'ongoing'])
                        ->whereDate('start_date', '<=', $tripDate->toDateString())
                        ->whereDate('end_date', '>=', $tripDate->toDateString())
                        ->exists();

                    $hasTravelOverlap = Booking::where('vehicle_id', $vehicle->id)
                        ->where('booking_type', 'travel')
                        ->whereIn('booking_status', ['pending', 'confirmed', 'ongoing'])
                        ->whereDate('start_date', $tripDate->toDateString())
                        ->where('pickup_time', $pickupTime)
                        ->exists();

                    if ($hasCarOverlap || $hasTravelOverlap) {
                        throw new \RuntimeException('Maaf, mobil sudah dipesan pada tanggal/jam tersebut. Silakan pilih waktu lain.');
                    }

                    $subtotalAmount = $vehicle->effectiveTravelPrice();
                    [$voucher, $discountAmount] = $this->applyVoucher($validated['voucher_code'] ?? null, $subtotalAmount);
                    $totalAmount = max($subtotalAmount - $discountAmount, 0);

                    $booking = Booking::create([
                        'booking_code' => $bookingCode,
                        'booking_type' => 'travel',
                        'vehicle_id' => $vehicle->id,
                        'schedule_id' => null,
                        'voucher_id' => $voucher?->id,
                        'voucher_code' => $voucher?->code,
                        'customer_name' => $validated['customer_name'],
                        'customer_ktp' => $validated['customer_ktp'],
                        'customer_whatsapp' => $whatsapp,
                        'customer_email' => $validated['customer_email'] ?? null,
                        'start_date' => $tripDate->toDateString(),
                        'pickup_time' => $pickupTime,
                        'end_date' => $tripDate->toDateString(),
                        'pickup_location' => $validated['pickup_location'],
                        'dropoff_location' => $validated['dropoff_location'],
                        'passenger_count' => (int) $validated['passenger_count'],
                        'subtotal_amount' => $subtotalAmount,
                        'discount_amount' => $discountAmount,
                        'total_amount' => $totalAmount,
                        'booking_status' => 'pending',
                        'notes' => $validated['notes'] ?? null,
                        'expires_at' => now()->addHours(24),
                    ]);
                } else {
                    Vehicle::where('id', $vehicle->id)->lockForUpdate()->first();

                    $startDate = Carbon::parse($validated['start_date'])->startOfDay();
                    $endDate = Carbon::parse($validated['end_date'])->startOfDay();
                    $days = $startDate->diffInDays($endDate) + 1;

                    // Bentrok dengan sewa harian lain maupun pesanan travel pada rentang tanggal tsb
                    $hasOverlap = Booking::where('vehicle_id', $vehicle->id)
                        ->whereIn('booking_type', ['car', 'travel'])
                        ->whereIn('booking_status', ['pending', 'confirmed', 'ongoing'])
                        ->whereDate('start_date', '<=', $endDate->toDateString())
                        ->whereDate('end_date', '>=', $startDate->toDateString())
                        ->exists();

                    if ($hasOverlap) {
                        throw new \RuntimeException('Maaf, mobil sudah dipesan pada rentang tanggal tersebut. Silakan pilih tanggal lain.');
                    }

                    $subtotalAmount = $days * (float) $vehicle->base_price;
                    [$voucher, $discountAmount] = $this->applyVoucher($validated['voucher_code'] ?? null, $subtotalAmount);
                    $totalAmount = max($subtotalAmount - $discountAmount, 0);

                    $booking = Booking::create([
                        'booking_code' => $bookingCode,
                        'booking_type' => 'car',
                        'vehicle_id' => $vehicle->id,
                        'schedule_id' => null,
                        'voucher_id' => $voucher?->id,
                        'voucher_code' => $voucher?->code,
                        'customer_name' => $validated['customer_name'],
                        'customer_ktp' => $validated['customer_ktp'],
                        'customer_whatsapp' => $whatsapp,
                        'customer_email' => $validated['customer_email'] ?? null,
                        'start_date' => $startDate->toDateString(),
                        'end_date' => $endDate->toDateString(),
                        'pickup_location' => $validated['pickup_location'],
                        'dropoff_location' => $validated['dropoff_location'],
                        'passenger_count' => 1,
                        'subtotal_amount' => $subtotalAmount,
                        'discount_amount' => $discountAmount,
                        'total_amount' => $totalAmount,
                        'booking_status' => 'pending',
                        'notes' => $validated['notes'] ?? null,
                        'expires_at' => now()->addHours(24),
                    ]);
                }

                Payment::create([
                    'booking_id' => $booking->id,
                    'payment_method' => $validated['payment_method'],
                    'payment_reference' => 'PAY-' . strtoupper(Str::random(10)),
                    'amount' => $booking->total_amount,
                    'payment_status' => 'pending',
                ]);

                return $booking;
            });
        } catch (QueryException $e) {
            if ($e->getCode() === '23505') {
                return back()->withInput()->withErrors([
                    'seat_ids' => 'Kursi yang dipilih baru saja terpesan. Silakan muat ulang dan pilih kursi lain.',
                ]);
            }
            throw $e;
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['booking' => $e->getMessage()]);
        }

        $verifiedCodes = $request->session()->get('verified_bookings', []);
        $verifiedCodes[] = $booking->booking_code;
        $request->session()->put('verified_bookings', array_unique($verifiedCodes));

        return redirect()
            ->route('bookings.payment', $booking->booking_code)
            ->with('success', 'Pesanan berhasil dibuat! Simpan kode booking Anda untuk pengecekan status.');
    }

    public function showPayment(Request $request, Booking $booking, MidtransService $midtrans): View|RedirectResponse
    {
        if (!$this->isBookingAuthorized($request, $booking)) {
            return redirect()
                ->route('bookings.check', ['code' => $booking->booking_code])
                ->withErrors(['booking_code' => 'Silakan verifikasi kode booking dan 4 digit terakhir WhatsApp Anda terlebih dahulu.']);
        }

        $booking->load(['vehicle', 'schedule.route', 'bookingSeats.vehicleSeat', 'latestPayment']);

        $paymentMethods = config('payment.methods');
        $activeMethodKey = $booking->latestPayment->payment_method ?? 'midtrans_sandbox';
        $activeMethod = $paymentMethods[$activeMethodKey] ?? reset($paymentMethods);

        $snapToken = null;
        $midtransError = null;
        $payment = $booking->latestPayment;

        if ($activeMethodKey === 'midtrans_sandbox' && $payment && $payment->payment_status !== 'verified') {
            $snapResult = $midtrans->getOrCreateSnapToken($booking, $payment);
            $snapToken = $snapResult['token'];
            $midtransError = $snapResult['error'];
        }

        return view('bookings.payment', [
            'booking' => $booking,
            'maskedKtp' => $this->maskKtp($booking->customer_ktp),
            'paymentMethods' => $paymentMethods,
            'activeMethodKey' => $activeMethodKey,
            'activeMethod' => $activeMethod,
            'snapToken' => $snapToken,
            'midtransError' => $midtransError,
            'midtransJsUrl' => $midtrans->snapJsUrl(),
            'midtransClientKey' => config('services.midtrans.client_key'),
            'midtransConfigured' => $midtrans->isConfigured(),
        ]);
    }

    public function changePaymentMethod(Request $request, Booking $booking): RedirectResponse
    {
        if (!$this->isBookingAuthorized($request, $booking)) {
            abort(403, 'Akses ditolak. Verifikasi pesanan Anda terlebih dahulu.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(array_keys(config('payment.methods')))],
        ]);

        $payment = $booking->latestPayment;
        abort_if(!$payment, 404);

        if ($payment->payment_status === 'verified') {
            return back()->with('success', 'Pembayaran sudah diverifikasi, metode tidak dapat diubah.');
        }

        $data = ['payment_method' => $validated['payment_method']];
        if ($payment->payment_method !== $validated['payment_method'] && $validated['payment_method'] !== 'midtrans_sandbox') {
            $data['snap_token'] = null;
        }

        $payment->update($data);

        return back()->with('success', 'Metode pembayaran berhasil diubah.');
    }

    public function uploadProof(Request $request, Booking $booking): RedirectResponse
    {
        if (!$this->isBookingAuthorized($request, $booking)) {
            abort(403, 'Akses ditolak. Verifikasi pesanan Anda terlebih dahulu.');
        }

        $validated = $request->validate([
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'proof_image.required' => 'Pilih foto bukti transfer terlebih dahulu.',
            'proof_image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $payment = $booking->latestPayment;
        abort_if(!$payment, 404);

        if ($payment->payment_status === 'verified') {
            return back()->with('success', 'Pembayaran ini sudah diverifikasi oleh admin.');
        }

        $path = $validated['proof_image']->store('payment_proofs', 'public');

        $payment->update([
            'proof_image_path' => $path,
            'payment_status' => 'waiting_verification',
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Bukti transfer berhasil diunggah! Admin akan segera memverifikasi pesanan Anda.');
    }

    public function showTicket(Request $request, Booking $booking): View|RedirectResponse
    {
        $isAdmin = $request->user() && $request->user()->role === 'admin';

        if (!$isAdmin && !$this->isBookingAuthorized($request, $booking)) {
            return redirect()
                ->route('bookings.check', ['code' => $booking->booking_code])
                ->withErrors(['booking_code' => 'Silakan verifikasi kode booking dan 4 digit terakhir WhatsApp Anda terlebih dahulu.']);
        }

        $booking->load(['vehicle', 'schedule.route', 'bookingSeats.vehicleSeat', 'latestPayment']);

        return view('bookings.ticket', [
            'booking' => $booking,
            'maskedKtp' => $this->maskKtp($booking->customer_ktp),
        ]);
    }

    public function checkForm(Request $request): View
    {
        return view('bookings.check', [
            'prefillCode' => $request->query('code'),
            'booking' => null,
            'maskedKtp' => null,
        ]);
    }

    public function checkStatus(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'booking_code' => ['required', 'string', 'max:32'],
            'whatsapp_last4' => ['required', 'digits:4'],
        ], [
            'whatsapp_last4.digits' => 'Masukkan tepat 4 digit terakhir nomor WhatsApp.',
        ]);

        $code = strtoupper(trim($validated['booking_code']));
        $booking = Booking::with(['vehicle', 'schedule.route', 'bookingSeats.vehicleSeat', 'latestPayment', 'review'])
            ->where('booking_code', $code)
            ->first();

        if (!$booking || substr($booking->customer_whatsapp, -4) !== $validated['whatsapp_last4']) {
            return back()
                ->withInput()
                ->withErrors(['booking_code' => 'Kode booking atau 4 digit terakhir WhatsApp tidak cocok.']);
        }

        $verifiedCodes = $request->session()->get('verified_bookings', []);
        $verifiedCodes[] = $booking->booking_code;
        $request->session()->put('verified_bookings', array_unique($verifiedCodes));

        return view('bookings.check', [
            'prefillCode' => $booking->booking_code,
            'booking' => $booking,
            'maskedKtp' => $this->maskKtp($booking->customer_ktp),
        ]);
    }

    private function isBookingAuthorized(Request $request, Booking $booking): bool
    {
        $verifiedCodes = $request->session()->get('verified_bookings', []);
        return in_array($booking->booking_code, $verifiedCodes, true);
    }

    private function generateBookingCode(): string
    {
        do {
            $code = 'JT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }

    private function normalizeWhatsapp(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        return $digits;
    }

    private function maskKtp(string $ktp): string
    {
        if (strlen($ktp) <= 6) {
            return '****';
        }
        return substr($ktp, 0, 4) . str_repeat('*', max(strlen($ktp) - 8, 4)) . substr($ktp, -4);
    }

    private function turnstileEnabled(): bool
    {
        return !empty(config('services.turnstile.site_key'))
            && !empty(config('services.turnstile.secret_key'));
    }

    private function verifyTurnstile(string $token, ?string $ip): bool
    {
        if ($token === '') {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => config('services.turnstile.secret_key'),
                    'response' => $token,
                    'remoteip' => $ip,
                ]);

            return $response->successful() && (bool) $response->json('success', false);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function applyVoucher(?string $rawCode, float $subtotal): array
    {
        $code = strtoupper(trim((string) $rawCode));
        if ($code === '') {
            return [null, 0.0];
        }

        $voucher = Voucher::where('code', $code)->lockForUpdate()->first();
        if (!$voucher || !$voucher->isUsableFor($subtotal)) {
            throw new \RuntimeException('Kode voucher tidak valid, sudah kedaluwarsa, atau belum memenuhi minimum transaksi.');
        }

        $discount = $voucher->calculateDiscount($subtotal);
        $voucher->increment('used_count');

        return [$voucher, $discount];
    }
}
