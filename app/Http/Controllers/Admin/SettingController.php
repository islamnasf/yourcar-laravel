<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::all_();

        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $numeric = ['base_fare', 'per_km', 'per_min', 'min_fare', 'booking_fee', 'commission_pct', 'free_ride_every', 'avg_speed_kmh'];
        foreach ($numeric as $key) {
            if ($request->has($key) && $request->input($key) !== '') {
                $value = (float) $request->input($key);
                if ($value >= 0) {
                    Setting::put($key, $value);
                }
            }
        }

        foreach (['instapay', 'vodafone_cash', 'payee_name', 'support_phone', 'city', 'currency'] as $key) {
            if ($request->has($key)) {
                Setting::put($key, mb_substr((string) $request->input($key), 0, 80));
            }
        }

        Setting::put('free_ride_enabled', $request->boolean('free_ride_enabled'));

        return back()->with('ok', 'تم حفظ الإعدادات');
    }
}
