<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'service_category_id',
        'name',
        'slug',
        'plate_number',
        'vehicle_type',
        'service_mode',
        'capacity',
        'facilities',
        'base_price',
        'travel_price',
        'photo_path',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'base_price' => 'decimal:2',
            'travel_price' => 'decimal:2',
        ];
    }

    public function supportsRental(): bool
    {
        return $this->vehicle_type === 'car'
            && in_array($this->service_mode ?? 'rental', ['rental', 'both'], true);
    }

    public function supportsTravel(): bool
    {
        return $this->vehicle_type === 'car'
            && in_array($this->service_mode ?? 'rental', ['travel', 'both'], true);
    }

    public function effectiveTravelPrice(): float
    {
        return (float) ($this->travel_price !== null && (float) $this->travel_price > 0
            ? $this->travel_price
            : $this->base_price);
    }

    public function serviceModeLabel(): string
    {
        if ($this->vehicle_type === 'bus') {
            return 'Bus';
        }

        return match ($this->service_mode ?? 'rental') {
            'travel' => 'Travel',
            'both' => 'Sewa & Travel',
            default => 'Sewa',
        };
    }

    public function serviceCategory(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(VehicleSeat::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
