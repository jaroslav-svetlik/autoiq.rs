<?php

use App\Http\Middleware\AddSecurityHeaders;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RedirectWwwToApexDomain;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Livewire\Exceptions\PublicPropertyNotFoundException;
use Livewire\Features\SupportFileUploads\MissingFileUploadsTraitException;
use Psr\Log\LogLevel;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([
        __DIR__.'/../app/Console/Commands',
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(AddSecurityHeaders::class);
        $middleware->append(RedirectWwwToApexDomain::class);

        $middleware->alias([
            'active' => EnsureUserIsActive::class,
            'legacy-role' => EnsureRole::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Crafted Livewire update payloads (scanners) target uploads or properties that
        // no component exposes. Answer 400 instead of 500 and log them as warnings.
        foreach ([MissingFileUploadsTraitException::class, PublicPropertyNotFoundException::class] as $class) {
            $exceptions->level($class, LogLevel::WARNING);
        }

        $exceptions->render(fn (MissingFileUploadsTraitException|PublicPropertyNotFoundException $e) => response()->json(['message' => 'Bad request.'], 400));
    })->create();
