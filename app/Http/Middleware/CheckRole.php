<?php

namespace App\Http\Middleware;

use App\Services\SecurityLogger;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['username' => 'Akun Anda dinonaktifkan. Silakan hubungi Administrator.']);
        }

        if (empty($roles)) {
            return $next($request);
        }

        if (! in_array($user->role, $roles, true)) {
            $denialMessage = 'Akses ditolak: Role Anda ('.strtoupper($user->role).') tidak memiliki izin mengakses modul ini.';

            if ($request->expectsJson()) {
                SecurityLogger::record('WARNING', 'HTTP 403 Forbidden (JSON): '.$denialMessage, null, $request);

                return response()->json(['message' => 'Akses ditolak: Anda tidak memiliki izin untuk fungsi ini.'], 403);
            }

            abort(403, $denialMessage);
        }

        return $next($request);
    }
}
