<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = (string) $request->header('Authorization', '');
        $token = trim(preg_replace('/^Bearer\s+/i', '', $header) ?? '');

        if ($token === '') {
            return response()->json(['error' => 'unauthorized'], 401);
        }

        $row = ApiToken::query()->with('user')->where('token', $token)->first();
        if (! $row || ! $row->user) {
            return response()->json(['error' => 'unauthorized'], 401);
        }

        $row->forceFill(['last_used_at' => now()])->save();
        Auth::setUser($row->user);
        $request->setUserResolver(fn () => $row->user);

        return $next($request);
    }
}
