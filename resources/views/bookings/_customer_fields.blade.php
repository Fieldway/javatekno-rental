<div class="pt-4 border-t border-slate-200 space-y-4">
    <div>
        <h2 class="text-lg font-bold text-slate-900">{{ $vehicle->vehicle_type === 'bus' ? '3.' : '2.' }} Data Pemesan (Tanpa Login)</h2>
        <p class="text-sm text-slate-500">Nomor WhatsApp aktif wajib diisi untuk konfirmasi dan verifikasi pesanan.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap *</label>
            <input type="text" name="customer_name" required value="{{ old('customer_name') }}"
                   placeholder="Sesuai KTP"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nomor KTP (16 digit) *</label>
            <input type="text" name="customer_ktp" required maxlength="16" pattern="[0-9]{16}"
                   value="{{ old('customer_ktp') }}" placeholder="3502xxxxxxxxxxxx"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nomor WhatsApp Aktif *</label>
            <input type="text" name="customer_whatsapp" required value="{{ old('customer_whatsapp') }}"
                   placeholder="081234567890"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email (Opsional)</label>
            <input type="email" name="customer_email" value="{{ old('customer_email') }}"
                   placeholder="nama@email.com"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
        <textarea name="notes" rows="2" placeholder="Contoh: minta jemput tepat waktu di pintu timur"
                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">{{ old('notes') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kode Voucher / Diskon (Opsional)</label>
        <input type="text" name="voucher_code" value="{{ old('voucher_code') }}" placeholder="Contoh: HEMAT10"
               class="w-full sm:w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase font-mono focus:border-indigo-500 focus:outline-none">
    </div>

    <div class="pt-2">
        <p class="text-sm font-semibold text-slate-800 mb-2">Pilih Metode Pembayaran *</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            @foreach (config('payment.methods') as $key => $method)
                @php
                    $defaultMethod = config('services.midtrans.server_key') ? 'midtrans_sandbox' : 'bca_transfer';
                    $subtitle = match ($method['type']) {
                        'gateway' => 'Verifikasi otomatis (Sandbox)',
                        'qris' => 'Scan QR lalu upload bukti bayar',
                        default => 'Transfer ke rekening ' . $method['short'] . ' (manual)',
                    };
                @endphp
                <label class="flex items-start gap-2.5 rounded-lg border border-slate-300 bg-white p-3 cursor-pointer hover:border-indigo-400 has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50">
                    <input type="radio" name="payment_method" value="{{ $key }}"
                           class="mt-0.5 accent-indigo-600"
                           {{ old('payment_method', $defaultMethod) === $key ? 'checked' : '' }} required>
                    <span class="text-xs">
                        <span class="block font-semibold text-slate-900">{{ $method['label'] }}</span>
                        <span class="block text-slate-500 mt-0.5">{{ $subtitle }}</span>
                    </span>
                </label>
            @endforeach
        </div>
    </div>

    @if (config('services.turnstile.site_key') && config('services.turnstile.secret_key'))
        <div class="rounded-lg bg-slate-50 border border-slate-200 p-4">
            <p class="text-xs font-semibold text-slate-500 uppercase mb-2">Verifikasi Anti-Bot (Cloudflare Turnstile)</p>
            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
        </div>
    @else
        <div class="rounded-lg bg-slate-50 border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase">Verifikasi Anti-Bot</p>
                <p class="text-sm text-slate-800 mt-0.5">Berapa hasil dari <strong>{{ $captchaQuestion }}</strong> ?</p>
            </div>
            <input type="number" name="captcha_answer" required placeholder="Jawaban"
                   class="w-28 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        </div>
    @endif
</div>
