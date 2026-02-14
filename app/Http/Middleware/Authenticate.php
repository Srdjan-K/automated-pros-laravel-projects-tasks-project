<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Exceptions\HttpResponseException;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo($request)
    {
        // For API requests, throw a proper 401 exception instead of redirecting
        if ($request->expectsJson()) {
            throw new HttpResponseException(
                response()->json(['message' => 'Unauthenticated.'], 401)
            );
        }

        // For web requests, we would redirect to login, but this is API-only
        // So we return JSON error instead
        return response()->json(['message' => 'Unauthenticated.'], 401);
    }
}
