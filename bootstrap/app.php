<?php

use Illuminate\Foundation\Application;
use App\Http\Middleware\CheckCashSession;
use App\Http\Middleware\CheckInstallation;
use App\Http\Middleware\PreventInstalledAccess;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Registrar alias de middlewares
        // Aplicar middleware global a rutas web (excepto setup)
        // Este middleware se aplicará automáticamente a través de las rutas
        $middleware->alias([
            'check.installation' => CheckInstallation::class,
            'prevent.installed' => PreventInstalledAccess::class,
            'check.cash.session' => CheckCashSession::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
