<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RideController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');

        $rides = Ride::query()
            ->with(['rider', 'driver'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.rides', compact('rides', 'status'));
    }
}
