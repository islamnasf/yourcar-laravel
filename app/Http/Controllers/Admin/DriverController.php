<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(): View
    {
        $drivers = User::query()->where('role', 'driver')->orderByDesc('created_at')->get();

        return view('admin.drivers', compact('drivers'));
    }

    public function update(User $user, string $action): RedirectResponse
    {
        if (! $user->isDriver()) {
            abort(404);
        }

        $user->status = $action === 'suspend' ? 'suspended' : 'active';
        if ($user->status !== 'active') {
            $user->online = false;
        }
        $user->save();

        return back()->with('ok', 'تم تحديث حالة السواق: '.$user->name);
    }
}
