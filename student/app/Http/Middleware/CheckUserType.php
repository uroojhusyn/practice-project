<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserType
{
    /**
     * Handle an incoming request.
     *
     * @param  int|string  ...$types
     */
    public function handle(Request $request, Closure $next, int|string ...$types): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('home');
        }

        $allowed = array_map('intval', $types);

        if (! in_array($user->user_type, $allowed, true)) {
            return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard')
                ->withErrors(['access' => 'You do not have permission to access that page.']);
        }

        return $next($request);
    }
}
