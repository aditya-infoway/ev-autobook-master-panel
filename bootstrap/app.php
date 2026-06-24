<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureEmployeeLoggedIn;
use App\Http\Middleware\EmployeeRoleMiddleware;
use App\Http\Middleware\CompanyDBMiddleware;
use App\Http\Middleware\EnsureCompanySelected;
use App\Http\Middleware\EnsureModuleMode;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'employee.auth'   => EnsureEmployeeLoggedIn::class,
            'employee.role'   => EmployeeRoleMiddleware::class,
            'company.db'      => CompanyDBMiddleware::class,
            'company.selected'=> EnsureCompanySelected::class,
            'module.mode' => EnsureModuleMode::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
