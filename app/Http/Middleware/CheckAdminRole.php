<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect('login');
        }

        if ($role === 'super_admin' && !auth()->user()->isSuperAdmin()) {
            return abort(403, 'Unauthorized access');
        }

        if ($role === 'admin' && !auth()->user()->isAdmin() && !auth()->user()->isSuperAdmin()) {
            return abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
