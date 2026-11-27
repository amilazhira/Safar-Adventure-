<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KhususAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->role !== 'admin') {
            return redirect()->route('booking-cepat.create')
                ->with('gagal', 'Halaman itu khusus untuk Pemilik/Admin.');
        }

        return $next($request);
    }
}
