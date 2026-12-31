<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekTipeUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->query('type') !== 'vip') {
            return redirect('/')->with('success', 'Akses Ditolak: Fitur ini hanya untuk pengguna VIP!');
        }

        return $next($request);
    }
}