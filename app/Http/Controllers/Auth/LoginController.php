<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect('/admin');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $phone = preg_replace('/[^\d+]/', '', $credentials['phone']) ?? '';
        $phone = preg_replace('/^\+20/', '0', $phone) ?? '';
        $phone = preg_replace('/^20(?=1)/', '0', $phone) ?? '';

        if (! Auth::attempt(['phone' => $phone, 'password' => $credentials['password']], $request->boolean('remember'))) {
            return back()->withErrors(['phone' => 'رقم أو كلمة مرور غلط'])->withInput();
        }

        if (! $request->user()->isAdmin()) {
            Auth::logout();

            return back()->withErrors(['phone' => 'الحساب ده مش حساب إدارة'])->withInput();
        }

        $request->session()->regenerate();

        return redirect()->intended('/admin');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
