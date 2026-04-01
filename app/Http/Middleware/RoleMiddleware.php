<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // kalau role kosong, jangan 403, arahkan dashboard
        if (!$user->role) {
            return redirect()->route('dashboard');
        }

        $userRole = strtolower(trim($user->role));
        $roles = array_map(fn($r) => strtolower(trim($r)), $roles);

        // kalau tidak cocok, jangan abort
        if (!in_array($userRole, $roles)) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
