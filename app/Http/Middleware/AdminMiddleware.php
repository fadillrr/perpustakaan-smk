<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // app/Http/Middleware/AdminMiddleware.php
    public function handle(Request $request, Closure $next): Response
    {
        // Cek: Apakah pengguna sudah login DAN rolenya adalah 'admin'?
        if (auth()->check() && auth()->user()->role === 'admin') {
            // Jika ya, izinkan lanjut.
            return $next($request);
        }

        // Jika tidak, tendang ke halaman login.
        return redirect('/login');
    }
}
