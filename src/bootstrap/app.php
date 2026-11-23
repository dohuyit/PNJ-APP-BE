<?php

use App\Helpers\ErrorHelper;
use App\Helpers\ResponseHelper;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Illuminate\Support\Facades\Route;
use Sentry\Laravel\Integration;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        using: function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api_landing.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));

        },
        commands: __DIR__ . '/../routes/console.php',
        health: '/up'
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->statefulApi();
        $middleware->redirectGuestsTo('/login');
        $middleware->alias([
            'log_request' => \App\Http\Middleware\LogRequestMiddleware::class,
//            'auth_sso'=>\App\Http\Middleware\AuthSsoMiddleware::class,
            'auth_export' => \App\Http\Middleware\AuthExportSignature::class,
        ]);
        $middleware->trustProxies(at: '*');
        #$middleware->trustHosts(at: ['localhost', '127.0.0.1', 'zbase.vn']);
        if (!\App\Helpers\EnvHelper::isProduction()) {
            $middleware->validateCsrfTokens(except: [
                'api/*',
            ]);
        }
    })
    ->withExceptions(function (Exceptions $exceptions) {
        Integration::handles($exceptions);
        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            return ResponseHelper::responseFail(code: ErrorHelper::HTTP_FORBIDDEN, statusCode: 403, message: $e->getMessage());
        });
    })->create();
