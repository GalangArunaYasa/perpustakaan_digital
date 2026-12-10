<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class GuestLogoutAndStay
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Ambil halaman terakhir yang dibuka user sebelum mengetik /login
            $lastUrl = session('last_visited_url', url('/'));

            return redirect($lastUrl)
                ->with('warning', 'Kamu masih login. Silakan logout terlebih dahulu untuk membuka halaman login.');
        }

        return $next($request);
    }
}