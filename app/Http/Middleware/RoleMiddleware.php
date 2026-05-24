<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Must be authenticated
        if (! auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'يجب تسجيل الدخول أولاً.');
        }

        $user = auth()->user();

        // 2. Account must be active
        if (! $user->is_active) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'تم تعطيل حسابك. تواصل مع المدير.');
        }

        // 3. Role must match
        if ($user->role !== $role) {
            // Redirect to their own dashboard instead of hard 403
            $redirectRoute = $user->role === 'manager'
                ? 'manager.dashboard'
                : 'employee.dashboard';

            return redirect()->route($redirectRoute)
                ->with('error', 'ليس لديك صلاحية للوصول إلى هذه الصفحة.');
        }

        // 4. Update last seen timestamp (throttled to once per minute)
        if (! $user->last_seen_at || $user->last_seen_at->diffInMinutes(now()) >= 1) {
            $user->timestamps = false;          // don't touch updated_at
            $user->last_seen_at = now();
            $user->save();
            $user->timestamps = true;
        }

        return $next($request);
    }
}
