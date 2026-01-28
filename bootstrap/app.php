<?php

use App\Exceptions\IncorrectUsernameOrPasswordException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Log;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        \App\Providers\RouteBindingServiceProvider::class,
        \Spatie\Permission\PermissionServiceProvider::class,
    ])
    ->withBindings([
        'path.public' => fn() => base_path('public_html'),
    ])
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'check.role' => \App\Http\Middleware\CheckRole::class,
            'valid.code' => \App\Http\Middleware\EnsureValidCode::class,
        ]);

        $middleware->group('api', [
            \App\Http\Middleware\SetLocale::class,
            SubstituteBindings::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {

        $exceptions->render(function (Throwable $exception, Request $request) {
            // return response()->json(['message' => $exception->getMessage()]);
            if ($exception instanceof AuthenticationException) {
                return exceptionResponse(__('exception.unauthenticated'), 401);
            }
            if ($exception instanceof ValidationException) {
                return exceptionResponse($exception->getMessage(), 422);
            }
            // return exceptionResponse($exception->getMessage(), 500);
            if ($request->is('api/*')) {
                if ($exception instanceof NotFoundHttpException) {
                    return exceptionResponse(__('exception.not_found'), 404);
                }
                if ($exception instanceof ValidationException) {
                    return exceptionResponse($exception->getMessage(), 422);
                }
                if ($exception instanceof AuthenticationException) {
                    return exceptionResponse(__('exception.unauthenticated'), 401);
                }

                if ($exception instanceof AuthorizationException) {
                    return exceptionResponse(__('exception.unauthorized'), 403);
                }

                if ($exception instanceof MethodNotAllowedHttpException) {
                    return exceptionResponse(__('exception.method_not_allowed'), 405);
                }

                if ($exception instanceof ModelNotFoundException) {
                    return exceptionResponse(__('exception.model_not_found'), 404);
                }

                if ($exception instanceof TokenMismatchException) {
                    return exceptionResponse(__('exception.token_mismatch'), 419);
                }

                if ($exception instanceof ThrottleRequestsException) {
                    return exceptionResponse(__('exception.too_many_requests'), 429);
                }

                if ($exception instanceof IncorrectUsernameOrPasswordException) {
                    return exceptionResponse(__('auth.incorrect_username_or_password'));
                }
                // if ($exception instanceof QueryException) {
                //     $errorInfo = $exception->getPrevious()->errorInfo[1];

                //     if ($exception->getCode() == '23000' && $errorInfo == '1062') {
                //         return exceptionResponse(__('exception.duplicate_entry'), 400);
                //     }
                //     if ($exception->getCode() == '23000' && $errorInfo == '1451') {
                //         return exceptionResponse(__('exception.record_associated'), 400);
                //     }
                //     if ($exception->getCode() == '23000' && $errorInfo == '1048') {
                //         return exceptionResponse(__('exception.missing_field'), 400);
                //     }
                //     if ($exception->getCode() == '23000' && $errorInfo == '1216') {
                //         return exceptionResponse(__('exception.foreign_key_constraint_add_update'), 400);
                //     }
                //     if ($exception->getCode() == '23000' && $errorInfo == '1217') {
                //         return exceptionResponse(__('exception.foreign_key_constraint_delete_update'), 400);
                //     }
                //     if ($exception->getCode() == '42000' && $errorInfo == '1142') {
                //         return exceptionResponse(__('exception.permission_denied'), 403);
                //     }
                //     if ($exception->getCode() == '42S22') {
                //         return exceptionResponse(__('exception.invalid_column_name'), 400);
                //     }
                //     if ($exception->getCode() == '42S02') {
                //         return exceptionResponse(__('exception.table_not_found'), 400);
                //     }
                //     if ($exception->getCode() == 'HY000' && $errorInfo == '1366') {
                //         return exceptionResponse(__('exception.incorrect_value_format'), 400);
                //     }
                //     if ($exception->getCode() == '22003') {
                //         return exceptionResponse(__('exception.out_of_range_value'), 400);
                //     }
                // }
                $exceptionKey = strtoupper(Str::random(8));
                Log::error("Exception Key: {$exceptionKey}", ['exception' => $exception]);
                return exceptionResponse(__('exception.unexpected_error') . " [Error ID: {$exceptionKey}]", 500);
            }
            $exceptionKey = strtoupper(Str::random(8));
            Log::error("Exception Key: {$exceptionKey}", ['exception' => $exception]);
            // return exceptionResponse(__('exception.unexpected_error') . " [Error ID: {$exceptionKey}]", 500);
            return response()->view('errors.error', ['code' => 500, 'exceptionKey' => $exceptionKey], 500);

            if ($exception instanceof NotFoundHttpException) {
                abort(404, 'Page not found');
            }

            if ($exception instanceof ValidationException) {
                return redirect()->back()->withErrors($exception->errors())->withInput();
            }

            // if ($exception instanceof AuthenticationException) {
            //     return redirect()->guest(route('login'))->with('error', __('exception.unauthenticated'));
            // }

            if ($exception instanceof AuthorizationException) {
                abort(403, 'Unauthorized action');
            }

            if ($exception instanceof MethodNotAllowedHttpException) {
                abort(405, 'Method not allowed');
            }

            if ($exception instanceof ModelNotFoundException) {
                abort(404, 'Resource not found');
            }

            if ($exception instanceof TokenMismatchException) {
                return redirect()->back()->with('error', __('exception.token_mismatch'));
            }

            if ($exception instanceof ThrottleRequestsException) {
                abort(429, 'Too many requests, please slow down');
            }

            // خيار عام لأي خطأ غير معروف
            abort(500, 'An unexpected error occurred');

            if (!$request->expectsJson()) {
                return redirect()->back()->withInput()->with('error', $exception->getMessage());
            }
        });
    })->create();
