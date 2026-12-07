<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Generates per-request CSP nonces and attaches baseline HTTP security headers.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));
        $request->attributes->set('csp_nonce', $nonce);
        View::share('cspNonce', $nonce);

        $response = $next($request);

        $formActions = ["'self'"];
        if (config('layanan.external.enabled')) {
            foreach ((array) config('layanan.external.allowed_hosts', []) as $host) {
                $cleanHost = strtolower(trim((string) $host));
                if ($cleanHost !== '' && preg_match('/^[a-z0-9.-]+$/', $cleanHost)) {
                    $formActions[] = 'https://' . $cleanHost;
                }
            }
        }

        $cspDirectives = [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}' https://cdn.jsdelivr.net",
            "style-src 'self' 'nonce-{$nonce}' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com",
            "style-src-elem 'self' 'nonce-{$nonce}' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com",
            "style-src-attr 'unsafe-inline'",
            "font-src 'self' https://cdnjs.cloudflare.com https://fonts.gstatic.com data:",
            "img-src 'self' data: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://logo.clearbit.com https://www.google.com https://unavatar.io https://*.cdninstagram.com https://*.fbcdn.net",
            "frame-src 'self' https://maps.google.com https://www.google.com",
            "connect-src 'self' https://cdn.jsdelivr.net",
            'form-action ' . implode(' ', array_unique($formActions)),
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "object-src 'none'",
        ];

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN', false);
        $response->headers->set('X-Content-Type-Options', 'nosniff', false);
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin', false);
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()', false);
        $response->headers->set('Content-Security-Policy', implode('; ', $cspDirectives), false);

        return $response;
    }
}
