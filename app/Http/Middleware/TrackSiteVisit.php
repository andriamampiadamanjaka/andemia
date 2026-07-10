<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackSiteVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            SiteVisit::query()->create([
                'visitor_hash' => hash('sha256', ($request->ip() ?? '').'|'.($request->userAgent() ?? '')),
                'path' => '/'.ltrim($request->path(), '/'),
                'method' => $request->method(),
                'referer' => $request->headers->get('referer'),
                'user_agent' => str($request->userAgent() ?? '')->limit(512, ''),
                'visited_at' => now(),
            ]);
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        return $request->isMethod('GET')
            && $response->isSuccessful()
            && ! $request->expectsJson()
            && ! $request->is(
                'admin',
                'admin/*',
                'dashboard',
                'profile',
                'profile/*',
                'login',
                'register',
                'forgot-password',
                'reset-password/*',
                'verify-email',
                'confirm-password',
                'sanctum/*',
                'up',
                'storage/*'
            );
    }
}
