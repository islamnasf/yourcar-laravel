<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\Settlement;
use App\Models\User;
use App\Services\Pricing;
use App\Services\RideFlow;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function online(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->online = $request->boolean('online');
        $user->last_seen_at = now();
        $user->save();

        return response()->json(['online' => (bool) $user->online]);
    }

    public function rides(Request $request): JsonResponse
    {
        $driver = $request->user();

        $active = Ride::query()
            ->where('driver_id', $driver->id)
            ->whereIn('status', ['accepted', 'arrived', 'started'])
            ->latest('id')
            ->first();

        $available = Ride::query()
            ->where('status', 'requested')
            ->whereNull('driver_id')
            ->where('created_at', '>=', now()->subMinutes(30))
            ->orderBy('created_at')
            ->limit(20)
            ->get()
            ->map(function (Ride $ride) use ($driver) {
                $row = $ride->toApiArray($driver);
                $row['riderName'] = $ride->rider?->name ?? 'عميل';
                $row['distanceToPickupKm'] = ($driver->last_lat !== null && $driver->last_lng !== null)
                    ? round(Pricing::haversine($driver->last_lat, $driver->last_lng, $ride->from_lat, $ride->from_lng), 2)
                    : null;

                return $row;
            })->values();

        $history = Ride::query()
            ->where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->orderByDesc('completed_at')
            ->limit(40)
            ->get()
            ->map(fn (Ride $r) => $r->toApiArray($driver))->values();

        return response()->json([
            'active' => $active ? $active->toApiArray($driver) : null,
            'available' => $available,
            'history' => $history,
            'driver' => $driver->toPublicArray(),
        ]);
    }

    public function location(Request $request): JsonResponse
    {
        $driver = $request->user();
        if ($request->filled('lat') && $request->filled('lng')) {
            $driver->last_lat = (float) $request->input('lat');
            $driver->last_lng = (float) $request->input('lng');
            $driver->last_seen_at = now();
            $driver->save();
        }

        return response()->json(['ok' => true]);
    }

    public function accept(Request $request, Ride $ride): JsonResponse
    {
        $driver = $request->user();

        if ($ride->status !== 'requested' || $ride->driver_id) {
            return response()->json(['error' => 'الرحلة اتقبلت خلاص'], 400);
        }

        $busy = Ride::query()
            ->where('driver_id', $driver->id)
            ->whereIn('status', ['accepted', 'arrived', 'started'])
            ->exists();
        if ($busy) {
            return response()->json(['error' => 'عندك رحلة شغالة'], 400);
        }

        $ride->driver_id = $driver->id;
        $ride->status = 'accepted';
        $ride->accepted_at = now();
        $ride->save();

        return response()->json(['ride' => $ride->toApiArray($driver)]);
    }

    public function status(Request $request, Ride $ride): JsonResponse
    {
        $driver = $request->user();
        if ($ride->driver_id !== $driver->id) {
            return response()->json(['error' => 'الرحلة غير موجودة'], 404);
        }

        $next = (string) $request->input('status', '');
        $allowed = RideFlow::FLOW[$ride->status] ?? [];
        if (! in_array($next, $allowed, true)) {
            return response()->json(['error' => 'تغيير حالة غير مسموح'], 400);
        }

        if ($next === 'arrived') {
            $ride->status = 'arrived';
            $ride->arrived_at = now();
            $ride->save();
        } elseif ($next === 'started') {
            $ride->status = 'started';
            $ride->started_at = now();
            $ride->save();
        } elseif ($next === 'completed') {
            RideFlow::complete($ride, $driver);
        }

        return response()->json([
            'ride' => $ride->fresh()->toApiArray($driver),
            'driver' => $driver->fresh()->toPublicArray(),
        ]);
    }

    public function settlement(Request $request): JsonResponse
    {
        $amount = (float) $request->input('amount');
        if (! ($amount > 0)) {
            return response()->json(['error' => 'المبلغ غلط'], 400);
        }

        $settlement = Settlement::query()->create([
            'code' => strtoupper(\Illuminate\Support\Str::random(8)),
            'driver_id' => $request->user()->id,
            'amount' => round($amount, 2),
            'method' => $request->input('method') === 'instapay' ? 'instapay' : 'vodafone',
            'reference' => mb_substr((string) $request->input('ref', ''), 0, 60),
            'status' => 'pending',
        ]);

        return response()->json(['settlement' => $settlement]);
    }
}
