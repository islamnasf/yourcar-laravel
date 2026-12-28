<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ride extends Model
{
    public const ACTIVE = ['requested', 'accepted', 'arrived', 'started'];

    protected $fillable = [
        'code', 'rider_id', 'driver_id',
        'from_lat', 'from_lng', 'from_label', 'to_lat', 'to_lng', 'to_label',
        'notes', 'distance_km', 'duration_min', 'fare', 'booking_fee', 'total',
        'commission_pct', 'commission', 'driver_earning', 'cash_collected',
        'free_ride', 'pay_method', 'status', 'cancelled_by',
        'accepted_at', 'arrived_at', 'started_at', 'completed_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'from_lat' => 'float', 'from_lng' => 'float',
            'to_lat' => 'float', 'to_lng' => 'float',
            'distance_km' => 'float', 'duration_min' => 'integer',
            'fare' => 'float', 'booking_fee' => 'float', 'total' => 'float',
            'commission_pct' => 'float', 'commission' => 'float',
            'driver_earning' => 'float', 'cash_collected' => 'float',
            'free_ride' => 'boolean',
            'accepted_at' => 'datetime', 'arrived_at' => 'datetime',
            'started_at' => 'datetime', 'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function rider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rider_id');
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE, true);
    }

    /**
     * Ride payload shared by the mobile API.
     */
    public function toApiArray(?User $viewer = null): array
    {
        $driver = $this->driver;
        $rider = $this->rider;

        $out = [
            'id' => $this->code,
            'status' => $this->status,
            'from' => ['lat' => $this->from_lat, 'lng' => $this->from_lng, 'label' => $this->from_label],
            'to' => ['lat' => $this->to_lat, 'lng' => $this->to_lng, 'label' => $this->to_label],
            'notes' => $this->notes,
            'distanceKm' => $this->distance_km,
            'durationMin' => $this->duration_min,
            'fare' => $this->fare,
            'bookingFee' => $this->booking_fee,
            'total' => $this->total,
            'commission' => $this->commission,
            'driverEarning' => $this->driver_earning,
            'freeRide' => (bool) $this->free_ride,
            'payMethod' => $this->pay_method,
            'createdAt' => $this->created_at?->getTimestampMs(),
            'acceptedAt' => $this->accepted_at?->getTimestampMs(),
            'completedAt' => $this->completed_at?->getTimestampMs(),
            'riderName' => $rider?->name ?? '',
            'driver' => $driver ? [
                'name' => $driver->name,
                'phone' => $driver->phone,
                'car' => $driver->car(),
                'rating' => (float) ($driver->rating ?: 5),
            ] : null,
        ];

        if ($viewer && $viewer->isDriver() && $driver && $driver->id === $viewer->id) {
            $out['riderPhone'] = $rider?->phone ?? '';
        }

        if ($viewer && $viewer->isRider() && $driver) {
            $out['driverPhone'] = $driver->phone;
        }

        return $out;
    }
}
