<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware(['web', 'role_guard:web,super_admin|admin'])
                ->prefix('admin')
                ->group(base_path('routes/admin.php'));

            Route::middleware(['web', 'role_guard:Hr,hr_admin'])
                ->prefix('hr_admin')
                ->group(base_path('routes/hr_admin.php'));

            Route::middleware(['web', 'role_guard:tl,team_lead'])
                ->prefix('team_lead')
                ->group(base_path('routes/team_lead.php'));

            Route::middleware(['web', 'role_guard:employee,employee'])
                ->prefix('employee')
                ->group(base_path('routes/employee.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn () => route('admin.login'));

        $middleware->alias([
            'admin_or_hr' => \App\Http\Middleware\AdminOrHr::class,
            'team_lead'   => \App\Http\Middleware\EnsureIsTeamLead::class,
            'role_guard'  => \App\Http\Middleware\EnsureRoleAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
