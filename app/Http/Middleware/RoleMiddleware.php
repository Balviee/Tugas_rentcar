<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // jika belum login
        if (!auth()->check()) {
            return redirect()->route('dashboard.index');
        }

        // jika role tidak sesuai
        if (auth()->user()->role !== $role) {
            abort(403, 'ANDA TIDAK MEMILIKI AKSES');
        }

        return $next($request);
    }
}
