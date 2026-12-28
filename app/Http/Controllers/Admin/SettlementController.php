<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Settlement;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettlementController extends Controller
{
    public function index(): View
    {
        $settlements = Settlement::query()->with('driver')->orderByDesc('created_at')->limit(200)->get();

        return view('admin.settlements', compact('settlements'));
    }

    public function update(Settlement $settlement, string $action): RedirectResponse
    {
        $settlement->status = $action === 'confirm' ? 'confirmed' : 'rejected';
        $settlement->confirmed_at = now();
        $settlement->save();

        return back()->with('ok', 'تم تحديث التحويل '.$settlement->code);
    }
}
