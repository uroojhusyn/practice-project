<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Allow only regular User (user_type = 2) users.
     */
    public function handle(Request $request, Closure $next): Response
    {
        return (new RoleMiddleware())->handle($request, $next, 'user');
    }
}
