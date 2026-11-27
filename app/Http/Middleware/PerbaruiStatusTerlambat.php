<?php

namespace App\Http\Middleware;

use App\Models\Booking;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PerbaruiStatusTerlambat
{
    public function handle(Request $request, Closure $next): Response
    {
        Booking::tandaiYangTerlambat();

        return $next($request);
    }
}
