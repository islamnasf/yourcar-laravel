<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class RiderController extends Controller
{
    public function index(): View
    {
        $riders = User::query()
            ->where('role', 'rider')
            ->withCount('ridesAsRider')
            ->orderByDesc('created_at')
            ->get()
            ->map(function (User $u) {
                $u->spent = round((float) $u->ridesAsRider()->where('status', 'completed')->sum('total'), 2);

                return $u;
            });

        return view('admin.riders', compact('riders'));
    }
}
