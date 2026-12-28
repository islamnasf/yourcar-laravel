<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\Settlement;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public static function totals(): array
    {
        $rides = Ride::query();
        $completed = Ride::query()->where('status', 'completed')->get();
        $gross = (float) $completed->sum('fare');
        $commission = (float) $completed->sum('commission');
        $collected = (float) Settlement::query()->where('status', 'confirmed')->sum('amount');

        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->startOfDay()->subDays($i);
            $next = (clone $day)->addDay();
            $rs = $completed->filter(fn (Ride $r) => $r->completed_at && $r->completed_at >= $day && $r->completed_at < $next);
            $days[] = [
                'date' => $day->toDateString(),
                'label' => $day->translatedFormat('D'),
                'rides' => $rs->count(),
                'revenue' => round((float) $rs->sum('fare'), 2),
            ];
        }

        return [
            'riders' => User::query()->where('role', 'rider')->count(),
            'drivers' => User::query()->where('role', 'driver')->count(),
            'driversPending' => User::query()->where('role', 'driver')->where('status', 'pending')->count(),
            'driversOnline' => User::query()->where('role', 'driver')->where('status', 'active')->where('online', true)->count(),
            'rides' => (clone $rides)->count(),
            'ridesToday' => Ride::query()->where('created_at', '>=', now()->startOfDay())->count(),
            'completed' => $completed->count(),
            'active' => Ride::query()->whereIn('status', Ride::ACTIVE)->count(),
            'gross' => round($gross, 2),
            'commission' => round($commission, 2),
            'collected' => round($collected, 2),
            'outstanding' => round($commission - $collected, 2),
            'avgFare' => $completed->count() ? round($gross / $completed->count(), 2) : 0,
            'days' => $days,
        ];
    }

    public function index(): View
    {
        $totals = self::totals();
        $recent = Ride::query()->with(['rider', 'driver'])->orderByDesc('created_at')->limit(8)->get();

        return view('admin.dashboard', compact('totals', 'recent'));
    }
}
