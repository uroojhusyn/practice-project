<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiUserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->user_type !== User::TYPE_USER) {
            return response()->json(['message' => 'Forbidden. User access required.'], 403);
        }

        return $next($request);
    }
}
