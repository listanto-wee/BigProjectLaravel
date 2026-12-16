<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('role')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session('role') !== 'admin') {
            abort(403, 'Akses ditolak! Fitur ini khusus Admin.');
        }

        return $next($request);
    }
}