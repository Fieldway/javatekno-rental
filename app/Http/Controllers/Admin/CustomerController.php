<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Rekap data pelanggan yang diperoleh dari transaksi pemesanan (dikelompokkan per nomor WhatsApp).
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $customers = Booking::query()
            ->select([
                'customer_whatsapp',
                DB::raw('MAX(customer_name) as customer_name'),
                DB::raw('MAX(customer_email) as customer_email'),
                DB::raw('COUNT(*) as total_bookings'),
                DB::raw("SUM(CASE WHEN booking_status IN ('confirmed','ongoing','completed') THEN total_amount ELSE 0 END) as total_spent"),
                DB::raw('MAX(created_at) as last_booking_at'),
            ])
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('customer_name', 'ilike', $like)
                        ->orWhere('customer_whatsapp', 'like', $like)
                        ->orWhere('customer_email', 'ilike', $like);
                });
            })
            ->groupBy('customer_whatsapp')
            ->orderByDesc('last_booking_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'search'));
    }
}
