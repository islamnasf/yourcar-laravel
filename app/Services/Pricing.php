<?php

namespace App\Services;

class Pricing
{
    /** Distance in km between two [lat,lng] points. */
    public static function haversine(?float $lat1, ?float $lng1, ?float $lat2, ?float $lng2): float
    {
        if ($lat1 === null || $lng1 === null || $lat2 === null || $lng2 === null) {
            return 0.0;
        }
        $r = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $r * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    /**
     * Same maths as the live web version: road factor 1.35, base + km + min, minimum fare.
     *
     * @param  array{lat: float|string, lng: float|string}  $from
     * @param  array{lat: float|string, lng: float|string}  $to
     * @return array{distanceKm: float, durationMin: int, fare: float, bookingFee: float, total: float, currency: string}
     */
    public static function estimate(array $from, array $to, ?array $settings = null): array
    {
        $s = $settings ?? \App\Models\Setting::all_();
        $km = self::haversine((float) $from['lat'], (float) $from['lng'], (float) $to['lat'], (float) $to['lng']) * 1.35;
        $minutes = $km / max(5.0, (float) $s['avg_speed_kmh']) * 60;
        $fare = (float) $s['base_fare'] + $km * (float) $s['per_km'] + $minutes * (float) $s['per_min'];
        $fare = max($fare, (float) $s['min_fare']);

        return [
            'distanceKm' => round($km, 2),
            'durationMin' => (int) round($minutes),
            'fare' => round($fare, 2),
            'bookingFee' => (float) $s['booking_fee'],
            'total' => round($fare + (float) $s['booking_fee'], 2),
            'currency' => (string) $s['currency'],
        ];
    }
}
