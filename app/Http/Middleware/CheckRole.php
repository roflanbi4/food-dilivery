<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/login')->withErrors(['email' => 'Учётная запись заблокирована']);
        }

        $allowed = [];
        foreach ($roles as $role) {
            foreach (explode(',', (string) $role) as $part) {
                $allowed[] = trim($part);
            }
        }

        if (!in_array($user->role->code, $allowed)) {
            abort(403, 'Недостаточно прав');
        }

        return $next($request);
    }
}
