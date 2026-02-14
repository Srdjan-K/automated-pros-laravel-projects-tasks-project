<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RequestLoggingMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $logData = [
            'user_id' => optional($request->user())->id,
            'endpoint' => $request->path(),
            'method' => $request->method(),
            'timestamp' => now()->toIso8601String(),
        ];

        Log::info('api_request', $logData);

        if (app()->environment('local') && method_exists($response, 'getData')) {
            $payload = $response->getData(true);
            $payload['meta'] = array_merge($payload['meta'] ?? [], [
                'request_log' => $logData,
            ]);

            $response->setData($payload);
        }

        return $response;
    }
}
