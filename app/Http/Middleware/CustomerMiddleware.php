<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Izinkan jika user adalah customer (role_id 3)
        if (Auth::check() && Auth::user()->role_id == 3) {
            return $next($request);
        }

        // Tolak akses jika bukan customer
        abort(403, 'AKSES DITOLAK. HANYA UNTUK CUSTOMER.');
    }
}
