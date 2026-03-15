<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Auth\Access\AuthorizationException;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions){
        $exceptions->render(function (AuthenticationException $e){
            return response()->json(['status'=>false,'message'=>'Unauthenticated'],401);
        });

        $exceptions->render(function (ModelNotFoundException $e){
            return response()->json(['status'=>false,'message'=>'Resource not found'],404);
        });

        $exceptions->render(function (AuthorizationException $e){
            return response()->json(['status'=>false,'message'=>'Forbidden'],403);
        });

        $exceptions->render(function (UnauthorizedException $e) {
            return response()->json(['status'=>false,'message'=>'You do not have the required role'], 403);
        });
   
        $exceptions->render(function (ThrottleRequestsException $e) {
            return response()->json(['status'=>false,'message'=>'Too many requests'], 429);
        });
  
    })->create();
