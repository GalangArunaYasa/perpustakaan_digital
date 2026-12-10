<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackLastPage
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Simpan URL hanya untuk request GET biasa, bukan halaman auth/AJAX
        if (
            $request->isMethod('GET') &&
            !$request->ajax() &&
            !$request->routeIs('login', 'register', 'logout')
        ) {
            session(['last_visited_url' => $request->fullUrl()]);
        }

        return $response;
    }
}