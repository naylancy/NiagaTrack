<?php

use App\Http\Middleware\CheckRole;
use App\Services\SecurityLogger;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->report(function (Throwable $e): void {
            $severity = ($e instanceof Error || $e instanceof QueryException) ? 'CRITICAL' : 'ERROR';
            if ($e instanceof HttpExceptionInterface && $e->getStatusCode() >= 500) {
                $severity = 'CRITICAL';
            }

            $message = $e->getMessage() ?: get_class($e);
            SecurityLogger::record($severity, $message, $e);
        });

        $exceptions->respond(function (Response $response, Throwable $e, Request $request): Response {
            $status = $response->getStatusCode();

            if (in_array($status, [401, 403, 419, 429], true)) {
                $reason = match ($status) {
                    401 => 'HTTP 401 Unauthorized: Kredensial atau sesi tidak valid.',
                    403 => 'HTTP 403 Forbidden: '.($e->getMessage() ?: 'Percobaan akses terlarang di luar hak akses (RBAC).'),
                    419 => 'HTTP 419 Page Expired: Token CSRF tidak valid atau kadaluarsa.',
                    429 => 'HTTP 429 Too Many Requests: Melebihi batas permintaan (Rate Limit).',
                };

                SecurityLogger::record('WARNING', $reason, $e, $request);
            }

            return $response;
        });
    })->create();
