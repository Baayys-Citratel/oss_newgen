<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Ambil token dari cookie
        $token = $request->cookie('api_token');

        // Jika ada token, set ke Authorization header agar dikenali oleh Laravel Sanctum/Passport/JWT
        if ($token) {
            $request->headers->set('Authorization', 'Bearer ' . $token);
            $request->headers->set('CKTApiKey', 'Ckt!@#2023');
            $request->headers->set('Content-Type', 'multipart/form-data');
        }

        return $next($request);
    }
}
