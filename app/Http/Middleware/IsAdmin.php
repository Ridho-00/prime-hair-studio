<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login DAN apakah dia seorang Admin (is_admin == 1)
        if (Auth::check() && Auth::user()->is_admin == 1) {
            return $next($request); // Silakan masuk
        }

        // Jika bukan bos, tendang balik ke halaman awal!
        return redirect('/')->with('error', 'Akses ditolak! Hanya bos yang boleh masuk ke sini.');
    }
}