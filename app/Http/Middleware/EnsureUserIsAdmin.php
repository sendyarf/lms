<?php

// app/Http/Middleware/EnsureUserIsAdmin.php
// app/Http/Middleware/EnsureUserIsAdmin.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login dan role-nya admin
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Jika bukan admin, redirect ke halaman user dashboard atau home
        return redirect('/user/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
    }
}