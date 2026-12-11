<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Allow only Admin (user_type = 1) users.
     */
    public function handle(Request $request, Closure $next): Response
    {
        return (new RoleMiddleware())->handle($request, $next, 'admin');
    }
}
