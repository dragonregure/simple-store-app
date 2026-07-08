<?php

use App\Http\Middleware\AuthenticateApiToken;
use App\Models\Order;
use App\Models\Product;
use App\Models\SaleSchedule;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands()
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth.token' => AuthenticateApiToken::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        $exceptions->render(function (ModelNotFoundException $exception, Request $request): ?JsonResponse {
            if (! $request->is('api/*')) {
                return null;
            }

            $message = match ($exception->getModel()) {
                Order::class => 'Order not found.',
                Product::class => 'Product not found.',
                SaleSchedule::class => 'Sale schedule not found.',
                default => 'Resource not found.',
            };

            return new JsonResponse([
                'message' => $message,
            ], Response::HTTP_NOT_FOUND);
        });

        $exceptions->render(function (NotFoundHttpException $exception, Request $request): ?JsonResponse {
            if (! $request->is('api/*')) {
                return null;
            }

            $previous = $exception->getPrevious();
            if ($previous instanceof ModelNotFoundException) {
                $message = match ($previous->getModel()) {
                    Order::class => 'Order not found.',
                    Product::class => 'Product not found.',
                    SaleSchedule::class => 'Sale schedule not found.',
                    default => 'Resource not found.',
                };

                return new JsonResponse([
                    'message' => $message,
                ], Response::HTTP_NOT_FOUND);
            }

            return new JsonResponse([
                'message' => 'Not found.',
            ], Response::HTTP_NOT_FOUND);
        });

        $exceptions->render(function (\Throwable $exception, Request $request): ?JsonResponse {
            if (! $request->is('api/*') || $exception instanceof ValidationException) {
                return null;
            }

            if ($exception instanceof AuthenticationException) {
                return new JsonResponse([
                    'message' => 'Unauthenticated.',
                ], Response::HTTP_UNAUTHORIZED);
            }

            if ($exception instanceof AuthorizationException) {
                return new JsonResponse([
                    'message' => $exception->getMessage() !== ''
                        ? $exception->getMessage()
                        : 'Forbidden.',
                ], Response::HTTP_FORBIDDEN);
            }

            if ($exception instanceof HttpExceptionInterface) {
                $statusCode = $exception->getStatusCode();
                $message = Response::$statusTexts[$statusCode] ?? 'Request failed';

                return new JsonResponse([
                    'message' => str_ends_with($message, '.') ? $message : $message.'.',
                ], $statusCode, $exception->getHeaders());
            }

            return new JsonResponse([
                'message' => 'Server Error.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        });
    })->create();
