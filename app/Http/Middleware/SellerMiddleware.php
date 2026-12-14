<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SellerMiddleware {
    public function handle(Request $request, Closure $next): Response {
        if (auth()->check() && in_array(auth()->user()->role, ['seller', 'admin'])) {
            return $next($request);
        }
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu sebagai seller.');
    }
}