<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // contoh pemakaian: ->middleware('role:admin,super_admin')
        if (! $user->hasAnyRole($roles)) {
            abort(403, 'Anda tidak punya akses ke halaman ini.');
        }

        if (! $user->is_active) {
            auth()->logout();
            return redirect()->route('login')->withErrors(['email' => 'User nonaktif.']);
        }

        return $next($request);
    }
}
