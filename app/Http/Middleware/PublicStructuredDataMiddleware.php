<?php
namespace App\Http\Middleware;

use App\Services\PublicStructuredData;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PublicStructuredDataMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (!$request->isMethod('GET') || $request->ajax() || $response->getStatusCode() !== 200) return $response;
        if (!str_contains(strtolower((string)$response->headers->get('Content-Type')), 'text/html')) return $response;
        if ($response->headers->has('Content-Encoding') || str_contains(strtolower((string)$response->headers->get('Content-Disposition')), 'attachment')) return $response;
        if (preg_match('/\bnoindex\b/i', (string)$response->headers->get('X-Robots-Tag'))) return $response;
        $html = $response->getContent();
        if (!is_string($html) || strlen($html) > 16 * 1024 * 1024 || !str_contains(strtolower($html), '</body>')) return $response;
        try {
            $schema = new PublicStructuredData((array)config('structured-data'));
            $updated = $schema->inject($html, $request->fullUrl());
            if ($updated !== $html) {
                $response->setContent($updated);
                $response->headers->remove('Content-Length');
                $response->headers->remove('ETag');
            }
        } catch (\Throwable $exception) {
            // Metadata must never take down the website or alter the original content.
            try { report($exception); } catch (\Throwable $reportingException) {}
        }
        return $response;
    }
}
