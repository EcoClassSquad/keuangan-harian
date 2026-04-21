<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ShareCurrentUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        if (\Illuminate\Support\Facades\Auth::check() || session('loginId')) {
            $currentUser = User::find(session('loginId'));
            view()->share('currentUser', $currentUser);
        }

        return $next($request);
    }
}
