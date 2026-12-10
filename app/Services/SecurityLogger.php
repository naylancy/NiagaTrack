<?php

namespace App\Services;

use App\Models\SystemErrorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class SecurityLogger
{
    private static bool $isReporting = false;

    /**
     * Record an application error or security event to both the audit log file and database.
     */
    public static function record(
        string $severity,
        string $message,
        ?Throwable $exception = null,
        ?Request $request = null,
        ?string $module = null
    ): void {
        if (self::$isReporting) {
            return;
        }

        self::$isReporting = true;

        try {
            $req = $request ?? (app()->bound('request') ? request() : null);

            if ($req instanceof Request && $req->attributes->get('_csa_logged')) {
                return;
            }

            $resolvedSeverity = strtoupper($severity);
            if (! in_array($resolvedSeverity, ['INFO', 'WARNING', 'ERROR', 'CRITICAL'], true)) {
                $resolvedSeverity = 'ERROR';
            }

            $resolvedModule = $module ? strtoupper($module) : self::detectModule($req);
            if (! in_array($resolvedModule, ['POS', 'WAREHOUSE', 'SURAT_JALAN', 'COURIER', 'AUTH', 'GENERAL'], true)) {
                $resolvedModule = 'GENERAL';
            }

            try {
                $userId = Auth::hasUser() ? Auth::id() : null;
            } catch (Throwable) {
                $userId = null;
            }
            $endpoint = $req instanceof Request ? mb_substr($req->fullUrl(), 0, 500) : 'cli/console';
            $method = $req instanceof Request ? mb_substr($req->method(), 0, 15) : 'CLI';
            $ipAddress = $req instanceof Request ? $req->ip() : '127.0.0.1';
            $stackTrace = $exception ? mb_substr($exception->getTraceAsString(), 0, 15000) : null;

            if ($req instanceof Request) {
                $req->attributes->set('_csa_logged', true);
            }

            // 1. Write to dedicated niagatrack_audit daily channel (never throw if file permissions fail)
            try {
                $psrLevel = match ($resolvedSeverity) {
                    'INFO' => 'info',
                    'WARNING' => 'warning',
                    'CRITICAL' => 'critical',
                    default => 'error',
                };

                Log::channel('niagatrack_audit')->{$psrLevel}($message, [
                    'user_id' => $userId,
                    'module' => $resolvedModule,
                    'severity' => $resolvedSeverity,
                    'endpoint' => $endpoint,
                    'method' => $method,
                    'ip_address' => $ipAddress,
                    'exception' => $exception ? get_class($exception) : null,
                ]);
            } catch (Throwable) {
                // Swallow file logging failure to avoid cascading crashes
            }

            // 2. Persist into MySQL system_error_logs safely
            try {
                SystemErrorLog::create([
                    'user_id' => $userId,
                    'module' => $resolvedModule,
                    'severity' => $resolvedSeverity,
                    'endpoint' => $endpoint,
                    'method' => $method,
                    'ip_address' => $ipAddress,
                    'message' => mb_substr($message, 0, 2000),
                    'stack_trace' => $stackTrace,
                ]);
            } catch (Throwable) {
                // Swallow DB failure so unreachable database does not trigger infinite exception loop
            }
        } finally {
            self::$isReporting = false;
        }
    }

    /**
     * Detect the functional NiagaTrack module from the incoming HTTP request.
     */
    public static function detectModule(?Request $request): string
    {
        if (! $request instanceof Request) {
            return 'GENERAL';
        }

        $path = strtolower($request->path());

        if (str_contains($path, 'delivery-order') || str_contains($path, 'surat-jalan')) {
            return 'SURAT_JALAN';
        }

        if (str_starts_with($path, 'pos') || str_starts_with($path, 'transactions')) {
            return 'POS';
        }

        if (str_starts_with($path, 'warehouse') || str_starts_with($path, 'products') || str_starts_with($path, 'categories')) {
            return 'WAREHOUSE';
        }

        if (str_starts_with($path, 'courier') || str_contains($path, 'tracking') || str_contains($path, 'track-order')) {
            return 'COURIER';
        }

        if (
            str_starts_with($path, 'login')
            || str_starts_with($path, 'register')
            || str_starts_with($path, 'logout')
            || str_starts_with($path, 'profile')
            || str_starts_with($path, 'users')
        ) {
            return 'AUTH';
        }

        return 'GENERAL';
    }
}
