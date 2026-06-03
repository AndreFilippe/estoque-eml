<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Security Headers
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN'); // Previne Clickjacking
        $response->headers->set('X-XSS-Protection', '1; mode=block'); // Previne ataques XSS refletidos
        $response->headers->set('X-Content-Type-Options', 'nosniff'); // Previne MIME-sniffing
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains'); // Força HTTPS (HSTS)
        
        // Content Security Policy (CSP) Básico - Permite scripts e estilos locais e CDNs confiáveis como Google Fonts/JsDelivr
        $response->headers->set('Content-Security-Policy', "default-src 'self' 'unsafe-inline' 'unsafe-eval' https://fonts.googleapis.com https://fonts.gstatic.com https://cdn.jsdelivr.net; img-src 'self' data: https:;");

        return $response;
    }
}
