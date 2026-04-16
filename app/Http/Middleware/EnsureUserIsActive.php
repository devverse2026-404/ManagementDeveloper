<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsActive
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && !Auth::user()->is_active && !Auth::user()->isSuperAdmin()) {
            Auth::logout();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda belum diaktifkan. Harap tunggu persetujuan Super Admin.']);
        }

        return $next($request);
    }
}
