<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle(Request $request, Closure $next)
    // {
    //     $role = session('role');

    //     if ($role === 'admin') {
    //         return $next($request);
    //     }

    //     if ($role === 'siswa') {
    //         abort(404); // tunjukkan halaman 404 custom jika siswa coba akses admin
    //     }

    //     // Kalau bukan admin & bukan siswa (misal belum login)
    //     return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
    // }

    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('loginLevel')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session('loginLevel') !== 'admin') {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses admin.')
                ?? redirect()->route('dashboardsiswa')->with('error', 'Anda bukan admin.');
        }

        return $next($request);
    }
}
