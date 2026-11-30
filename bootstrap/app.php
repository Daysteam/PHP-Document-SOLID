<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Str;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('api/*') ? null : route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function(NotFoundHttpException $e,Request $request ) {
            if($request->is('api/*')){
                if($e->getPrevious() instanceof ModelNotFoundException){
                    $modelName = Str::lower(
                        class_basename($e->getPrevious()->getModel())
                    );

                    return response()->json([
                        'success' => false,
                        'code' => 404,
                        'message' => "Data $modelName tidak ada"
                    ],404);
                }

                return response()->json([
                    'success' => false,
                    'code' => 404,
                    'message' => "Route tidak ada"
                ],404);
            }
        });
        // 400: invalid request
        $exceptions->render(
            function (InvalidArgumentException $e, Request $request) {
                if ($request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'code' => 400,
                        'message' => $e->getMessage()
                    ], 400);
                }
            }
        );
        // 500: internal server error
        $exceptions->render(
            function(Throwable $e, Request $request){
                if($request->is('api/*')){
                    Log::warning('Internal Server Error',[
                        'exception' => get_class($e),
                        'message'   => $e->getMessage(),
                        'file'      => $e->getFile(),
                        'line'      => $e->getLine(),
                        'url'       => $request->fullUrl(),
                        'method'    => $request->method(),
                    ]);
                    return response()->json([
                        'success' => false,
                        'code' => 500,
                        'message' => "Internal server error"
                    ],500);
                }
            }
        );
        
    })->create();
