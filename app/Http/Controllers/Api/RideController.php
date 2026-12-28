<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\Setting;
use App\Services\Pricing;
use App\Services\RideFlow;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RideController extends Controller
{
    public function estimate(Request $request): JsonResponse
    {
        $from = $request->input('from');
        $to = $request->input('to');
        if (! is_array($from) || ! is_array($to) || ! isset($from['lat'], $to['lat'])) {
            return response()->json(['error' => 'حدد نقطة الانطلاق والوصول'], 400);
        }

        return response()->json(Pricing::estimate($from, $to));
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user->isRider()) {
            return response()->json(['error' => 'الحساب ده مش حساب عميل'], 403);
        }

        $from = $request->input('from');
        $to = $request->input('to');
        if (! is_array($from) || ! is_array($to) || ! isset($from['lat'], $to['lat'])) {
            return response()->json(['error' => 'حدد نقطة الانطلاق والوصول على الخريطة'], 400);
        }

        $active = Ride::query()
            ->where('rider_id', $user->id)
            ->whereIn('status', Ride::ACTIVE)
            ->exists();
        if ($active) {
            return response()->json(['error' => 'عندك رحلة شغالة بالفعل'], 400);
        }

        $settings = Setting::all_();
        $q = Pricing::estimate($from, $to, $settings);

        $ride = Ride::query()->create([
            'code' => RideFlow::newCode(),
            'rider_id' => $user->id,
            'driver_id' => null,
            'from_lat' => (float) $from['lat'],
            'from_lng' => (float) ($from['lng'] ?? 0),
            'from_label' => mb_substr((string) ($from['label'] ?? ''), 0, 120),
            'to_lat' => (float) $to['lat'],
            'to_lng' => (float) ($to['lng'] ?? 0),
            'to_label' => mb_substr((string) ($to['label'] ?? ''), 0, 120),
            'notes' => mb_substr((string) $request->input('notes', ''), 0, 200),
            'distance_km' => $q['distanceKm'],
            'duration_min' => $q['durationMin'],
            'fare' => $q['fare'],
            'booking_fee' => $q['bookingFee'],
            'total' => $q['total'],
            'commission_pct' => (float) $settings['commission_pct'],
            'commission' => 0,
            'driver_earning' => 0,
            'pay_method' => $request->input('payMethod') === 'instapay' ? 'instapay' : 'cash',
            'status' => 'requested',
        ]);

        return response()->json(['ride' => $ride->toApiArray($user)]);
    }

    public function mine(Request $request): JsonResponse
    {
        $rides = Ride::query()
            ->where('rider_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->limit(60)
            ->get();

        return response()->json([
            'rides' => $rides->map(fn (Ride $r) => $r->toApiArray($request->user()))->values(),
        ]);
    }

    public function show(Request $request, Ride $ride): JsonResponse
    {
        $user = $request->user();
        if ($ride->rider_id !== $user->id && $ride->driver_id !== $user->id && ! $user->isAdmin()) {
            return response()->json(['error' => 'forbidden'], 403);
        }

        return response()->json(['ride' => $ride->toApiArray($user)]);
    }

    public function cancel(Request $request, Ride $ride): JsonResponse
    {
        $user = $request->user();
        if ($ride->rider_id !== $user->id && $ride->driver_id !== $user->id) {
            return response()->json(['error' => 'forbidden'], 403);
        }
        if (! in_array($ride->status, ['requested', 'accepted', 'arrived'], true)) {
            return response()->json(['error' => 'مينفعش تلغي الرحلة في الحالة دي'], 400);
        }

        $ride->status = 'cancelled';
        $ride->cancelled_by = $user->role;
        $ride->cancelled_at = now();
        $ride->save();

        return response()->json(['ride' => $ride->toApiArray($user)]);
    }
}
