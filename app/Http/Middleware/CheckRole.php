<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Cocokkan role_id (misal: '1') atau nama role (misal: 'admin')
        $roleMap = [
            1 => 'admin',
            2 => 'petugas',
            3 => 'member',
        ];

        $userRoleId = (string) $user->role_id;
        $userRoleName = $user->role->name ?? ($roleMap[$user->role_id] ?? null);

        $allowed = in_array($userRoleId, $roles, true)
            || ($userRoleName !== null && in_array($userRoleName, $roles, true));

        if (! $allowed) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}