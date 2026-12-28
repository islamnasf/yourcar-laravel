<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->query('from') ? \Illuminate\Support\Carbon::parse($request->query('from'))->startOfDay() : now()->subDays(30)->startOfDay();
        $to = $request->query('to') ? \Illuminate\Support\Carbon::parse($request->query('to'))->endOfDay() : now()->endOfDay();

        $rides = Ride::query()->with(['rider', 'driver'])->whereBetween('created_at', [$from, $to])->get();
        $completed = $rides->where('status', 'completed');

        $byDriver = $completed->groupBy(fn (Ride $r) => $r->driver?->name ?? '—')
            ->map(fn ($rows, $name) => [
                'name' => $name,
                'rides' => $rows->count(),
                'gross' => round((float) $rows->sum('fare'), 2),
                'commission' => round((float) $rows->sum('commission'), 2),
                'free' => $rows->where('free_ride', true)->count(),
            ])->sortByDesc('gross')->values();

        return view('admin.reports', [
            'from' => $from,
            'to' => $to,
            'count' => $rides->count(),
            'completed' => $completed->count(),
            'cancelled' => $rides->where('status', 'cancelled')->count(),
            'gross' => round((float) $completed->sum('fare'), 2),
            'commission' => round((float) $completed->sum('commission'), 2),
            'freeRides' => $completed->where('free_ride', true)->count(),
            'byDriver' => $byDriver,
        ]);
    }
}
