<?php

// app/Http/Middleware/AdminMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use app\Http\Middleware\RoleMiddleware;


class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login'); // redirect ke login jika belum login
        }

        // Cek role admin
        if (Auth::user()->role !== 'admin') {
            return abort(403, 'Unauthorized'); // bisa juga redirect ke home
        }

        return $next($request);
    }
}

