<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Cek apakah user login
        if (!auth()->check()) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        $userRole = auth()->user()->role;

        // Admin bisa akses semua halaman
        if ($userRole === 'admin') {
            return $next($request);
        }

        // Kalau role user ada di daftar role yg diizinkan
        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        // Kalau tidak, akses ditolak
        abort(403, 'Akses ditolak.');
    }
}
