<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request for allowed roles ('admin', 'user', '1', '2').
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('home');
        }

        $allowedTypes = array_filter(array_map(function (string $role): ?int {
            return match (strtolower(trim($role))) {
                'admin', '1' => User::TYPE_ADMIN,
                'user', '2' => User::TYPE_USER,
                default => null,
            };
        }, $roles), fn (?int $type) => $type !== null);

        if (! in_array($user->user_type, $allowedTypes, true)) {
            return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard')
                ->withErrors(['access' => 'You do not have permission to access that page.']);
        }

        return $next($request);
    }
}
