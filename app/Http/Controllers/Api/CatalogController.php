<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class CatalogController extends Controller
{
    public function ping(): JsonResponse
    {
        return response()->json(['ok' => true, 't' => now()->getTimestampMs()]);
    }

    public function publicSettings(): JsonResponse
    {
        $s = Setting::all_();

        return response()->json([
            'currency' => $s['currency'],
            'baseFare' => (float) $s['base_fare'],
            'perKm' => (float) $s['per_km'],
            'perMin' => (float) $s['per_min'],
            'minFare' => (float) $s['min_fare'],
            'bookingFee' => (float) $s['booking_fee'],
            'commissionPct' => (float) $s['commission_pct'],
            'freeRideEnabled' => (bool) $s['free_ride_enabled'],
            'freeRideEvery' => (int) $s['free_ride_every'],
            'instapay' => $s['instapay'],
            'vodafoneCash' => $s['vodafone_cash'],
            'payeeName' => $s['payee_name'],
            'supportPhone' => $s['support_phone'],
            'city' => $s['city'],
        ]);
    }
}
