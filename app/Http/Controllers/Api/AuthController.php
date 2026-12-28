<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public static function normalisePhone(?string $phone): string
    {
        $p = preg_replace('/[^\d+]/', '', (string) $phone) ?? '';
        $p = preg_replace('/^\+20/', '0', $p) ?? '';
        $p = preg_replace('/^20(?=1)/', '0', $p) ?? '';

        return $p;
    }

    public function register(Request $request): JsonResponse
    {
        $role = $request->input('role') === 'driver' ? 'driver' : 'rider';
        $name = trim((string) $request->input('name', ''));
        $phone = self::normalisePhone($request->input('phone'));
        $password = (string) $request->input('password', '');

        if (mb_strlen($name) < 3) {
            return response()->json(['error' => 'الاسم قصير'], 400);
        }
        if (! preg_match('/^01\d{9}$/', $phone)) {
            return response()->json(['error' => 'رقم الموبايل غير صحيح (11 رقم يبدأ بـ 01)'], 400);
        }
        if (mb_strlen($password) < 6) {
            return response()->json(['error' => 'كلمة المرور 6 حروف على الأقل'], 400);
        }
        if (User::query()->where('phone', $phone)->exists()) {
            return response()->json(['error' => 'الرقم مسجل بالفعل'], 400);
        }

        $carModel = trim((string) $request->input('carModel', ''));
        $plate = trim((string) $request->input('plate', ''));
        if ($role === 'driver' && ($carModel === '' || $plate === '')) {
            return response()->json(['error' => 'بيانات العربية مطلوبة'], 400);
        }

        $user = User::query()->create([
            'name' => $name,
            'phone' => $phone,
            'password' => $password,
            'role' => $role,
            'status' => $role === 'driver' ? 'pending' : 'active',
            'car_model' => $role === 'driver' ? $carModel : null,
            'car_plate' => $role === 'driver' ? $plate : null,
            'car_color' => $role === 'driver' ? trim((string) $request->input('carColor', '')) : null,
            'online' => false,
        ]);

        if ($role === 'driver') {
            return response()->json([
                'pending' => true,
                'message' => 'تم التسجيل. حسابك في انتظار موافقة الإدارة.',
            ]);
        }

        return response()->json([
            'token' => ApiToken::issue($user),
            'user' => $user->toPublicArray(),
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $phone = self::normalisePhone($request->input('phone'));
        $user = User::query()->where('phone', $phone)->first();

        if (! $user || ! Hash::check((string) $request->input('password', ''), $user->password)) {
            return response()->json(['error' => 'رقم أو كلمة مرور غلط'], 401);
        }
        if ($user->status === 'pending') {
            return response()->json(['error' => 'حسابك لسه في انتظار موافقة الإدارة'], 403);
        }
        if ($user->status === 'suspended') {
            return response()->json(['error' => 'حسابك موقوف. كلم الدعم.'], 403);
        }

        return response()->json([
            'token' => ApiToken::issue($user),
            'user' => $user->toPublicArray(),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['user' => $request->user()->toPublicArray()]);
    }

    public function password(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! Hash::check((string) $request->input('oldPassword', ''), $user->password)) {
            return response()->json(['error' => 'كلمة المرور الحالية غلط'], 400);
        }
        $new = (string) $request->input('newPassword', '');
        if (mb_strlen($new) < 6) {
            return response()->json(['error' => 'كلمة المرور الجديدة 6 حروف على الأقل'], 400);
        }
        $user->password = $new;
        $user->save();

        return response()->json(['ok' => true]);
    }
}
