<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_RIDER = 'rider';
    public const ROLE_DRIVER = 'driver';
    public const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'name', 'phone', 'email', 'password', 'role', 'status',
        'car_model', 'car_plate', 'car_color', 'online',
        'last_lat', 'last_lng', 'last_seen_at', 'rating', 'rating_count',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'online' => 'boolean',
            'last_seen_at' => 'datetime',
            'rating' => 'float',
            'rating_count' => 'integer',
            'last_lat' => 'float',
            'last_lng' => 'float',
        ];
    }

    public function ridesAsRider(): HasMany
    {
        return $this->hasMany(Ride::class, 'rider_id');
    }

    public function ridesAsDriver(): HasMany
    {
        return $this->hasMany(Ride::class, 'driver_id');
    }

    public function settlements(): HasMany
    {
        return $this->hasMany(Settlement::class, 'driver_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isDriver(): bool
    {
        return $this->role === self::ROLE_DRIVER;
    }

    public function isRider(): bool
    {
        return $this->role === self::ROLE_RIDER;
    }

    public function car(): ?array
    {
        if (! $this->isDriver() || ! $this->car_model) {
            return null;
        }

        return [
            'model' => $this->car_model,
            'plate' => $this->car_plate,
            'color' => $this->car_color,
        ];
    }

    /**
     * Shape used by both the API and the dashboard.
     */
    public function toPublicArray(): array
    {
        $out = [
            'id' => $this->id,
            'role' => $this->role,
            'name' => $this->name,
            'phone' => $this->phone,
            'status' => $this->status,
            'car' => $this->car(),
            'online' => (bool) $this->online,
            'createdAt' => $this->created_at?->getTimestampMs(),
            'rating' => (float) ($this->rating ?: 5),
            'ratingCount' => (int) $this->rating_count,
        ];

        if ($this->isDriver()) {
            $out['stats'] = $this->driverStats();
        }

        return $out;
    }

    public function driverStats(): array
    {
        $settings = Setting::all_();
        $done = $this->ridesAsDriver()->where('status', 'completed')->get();
        $gross = (float) $done->sum('fare');
        $commission = (float) $done->sum('commission');
        $paid = (float) $this->settlements()->where('status', 'confirmed')->sum('amount');
        $count = $done->count();
        $cycle = (int) ($settings['free_ride_every'] ?: 4) + 1;

        return [
            'completed' => $count,
            'gross' => round($gross, 2),
            'commission' => round($commission, 2),
            'owed' => round($commission - $paid, 2),
            'paid' => round($paid, 2),
            'freeRidesEarned' => intdiv($count, $cycle),
            'ridesUntilFree' => ($settings['free_ride_enabled'] ?? true) ? ($cycle - ($count % $cycle)) : null,
        ];
    }
}
