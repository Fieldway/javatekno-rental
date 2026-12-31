<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'booking_type',
        'vehicle_id',
        'schedule_id',
        'voucher_id',
        'voucher_code',
        'customer_name',
        'customer_ktp',
        'customer_whatsapp',
        'customer_email',
        'start_date',
        'pickup_time',
        'end_date',
        'pickup_location',
        'dropoff_location',
        'passenger_count',
        'subtotal_amount',
        'discount_amount',
        'total_amount',
        'booking_status',
        'notes',
        'admin_notes',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'customer_ktp' => 'encrypted',
            'start_date' => 'date',
            'end_date' => 'date',
            'subtotal_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'expires_at' => 'datetime',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
