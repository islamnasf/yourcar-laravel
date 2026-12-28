<?php

namespace App\Services;

use App\Models\Ride;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Str;

class RideFlow
{
    public const FLOW = [
        'accepted' => ['arrived'],
        'arrived' => ['started'],
        'started' => ['completed'],
    ];

    public static function newCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (Ride::query()->where('code', $code)->exists());

        return $code;
    }

    /**
     * Mark a ride completed and settle the commission, including the free-ride bonus
     * (every N completed rides the next one carries no commission).
     */
    public static function complete(Ride $ride, User $driver): Ride
    {
        $settings = Setting::all_();
        $before = Ride::query()
            ->where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->where('id', '!=', $ride->id)
            ->count();

        $cycle = (int) ($settings['free_ride_every'] ?: 4) + 1;
        $free = ($settings['free_ride_enabled'] ?? true) && (($before + 1) % $cycle === 0);

        $ride->completed_at = now();
        $ride->status = 'completed';
        $ride->free_ride = $free;
        $ride->commission_pct = (float) $settings['commission_pct'];
        $ride->commission = $free ? 0 : round($ride->fare * (float) $settings['commission_pct'] / 100, 2);
        $ride->driver_earning = round($ride->fare - $ride->commission, 2);
        $ride->cash_collected = round($ride->fare + $ride->booking_fee, 2);
        $ride->save();

        return $ride;
    }

    public static function nextStatus(string $current): ?string
    {
        return self::FLOW[$current][0] ?? null;
    }
}
