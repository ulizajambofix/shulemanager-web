<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Routing;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            $modulesPath = app_path('Modules');

            if (!is_dir($modulesPath)) {
                return;
            }

            foreach (scandir($modulesPath) as $module) {
                if (in_array($module, ['.', '..'])) {
                    continue;
                }

                $routeFile = $modulesPath . '/' . $module . '/routes.php';

                if (file_exists($routeFile)) {
                    Route::prefix('api')
                        ->middleware('api')
                        ->group($routeFile);
                }
            }
        }
        // then: function () {
        //     $modulesPath = app_path('Modules');

        //     if (!is_dir($modulesPath)) {
        //         return;
        //     }

        //     foreach (scandir($modulesPath) as $module) {
        //         if (in_array($module, ['.', '..'])) {
        //             continue;
        //         }

        //         $routeFile = $modulesPath . '/' . $module . '/routes.php';

        //         if (file_exists($routeFile)) {
        //             require $routeFile;
        //         }
        //     }
        // }
    )
    // ->withMiddleware(function (Middleware $middleware): void {
    //      // Route middleware (aliases)
    //     $middleware->alias([
    //         'api' =>  \App\Http\Middleware\SetSchoolContext::class,
    //     ]);
    // })

    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('api', [
            \App\Http\Middleware\SetSchoolContext::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
