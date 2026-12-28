<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureRoleAccess
{
    private const ALL_GUARDS = ['web', 'Hr', 'tl', 'employee'];

    public function handle(Request $request, Closure $next, string $guard, string $allowedRoles = '')
    {
        if (Auth::guard($guard)->check()) {
            $user = Auth::guard($guard)->user();
            $roles = array_filter(explode('|', $allowedRoles));

            if (!empty($roles) && !in_array($user->role, $roles, true)) {
                abort(403, 'Unauthorized role for this section.');
            }

            if ($guard === 'employee' && ($user->status ?? 'active') !== 'active') {
                Auth::guard('employee')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('admin.login')
                    ->with('error', 'Your account is pending approval or inactive.');
            }

            if ($guard === 'tl' && $user->employee && ($user->employee->status ?? 'active') !== 'active') {
                Auth::guard('tl')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('admin.login')
                    ->with('error', 'Your account is pending approval or inactive.');
            }

            Auth::shouldUse($guard);

            return $next($request);
        }

        // If authenticated under a different guard, deny access with 403 rather than leaking screens
        foreach (self::ALL_GUARDS as $otherGuard) {
            if ($otherGuard !== $guard && Auth::guard($otherGuard)->check()) {
                abort(403, 'Unauthorized. You do not have permission to access this portal.');
            }
        }

        return redirect()->route('admin.login');
    }
}
