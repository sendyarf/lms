<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsUser
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login dan role-nya user
        if (auth()->check() && auth()->user()->role === 'user') {
            return $next($request);
        }

        // Jika bukan user, redirect ke halaman lain (misalnya home)
        return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
    }
}