<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class SiswaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle(Request $request, Closure $next)
    // {
    //     if (session('role') === 'admin' || session('role') === 'siswa') {
    //         return $next($request);
    //     }

    //     return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
    // }

    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('loginLevel')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!in_array(session('loginLevel'), ['siswa', 'admin'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses halaman siswa.');
        }

        return $next($request);
    }
}
