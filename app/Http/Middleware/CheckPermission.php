<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if ($user->isAdmin()) {
            return $next($request);
        }

        $flatPermissions = [];
        foreach ($permissions as $entry) {
            foreach (explode('|', $entry) as $slug) {
                $slug = trim($slug);
                if ($slug !== '') {
                    $flatPermissions[] = $slug;
                }
            }
        }

        if (!$user->hasAnyPermission($flatPermissions)) {
            abort(403, 'Unauthorized: You do not have the required permission [' . implode(' / ', $flatPermissions) . '].');
        }

        return $next($request);
    }
}
