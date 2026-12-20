<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingSeat extends Model
{
    protected $fillable = [
        'booking_id',
        'schedule_id',
        'vehicle_seat_id',
        'seat_price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'seat_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function vehicleSeat(): BelongsTo
    {
        return $this->belongsTo(VehicleSeat::class);
    }
}
