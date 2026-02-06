<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSiswa
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Jika tidak ada session 'siswa', tendang ke halaman login
        if (!session()->has('siswa')) {
            return redirect('/')->with('error', 'Login dulu, Tuan.');
        }
        return $next($request);
    }
}
