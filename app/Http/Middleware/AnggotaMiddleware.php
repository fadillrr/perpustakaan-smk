<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AnggotaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // app/Http/Middleware/AnggotaMiddleware.php
    public function handle(Request $request, Closure $next): Response
    {
        // Cek: Apakah pengguna sudah login DAN rolenya adalah 'anggota'?
        if (auth()->check() && auth()->user()->role === 'anggota') {
            // Jika ya, izinkan lanjut.
            return $next($request);
        }

        // Jika tidak, tendang ke halaman login.
        return redirect('/login');
    }
}
