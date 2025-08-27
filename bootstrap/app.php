<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Http\Middleware\LocaleMiddleware;
use App\Http\Middleware\ApiUserAuth;
use App\Http\Middleware\ApiAuth;
use App\Http\Middleware\EncryptCookies;
use App\Http\Middleware\UserPermission;

return Application::configure(basePath: dirname(__DIR__))
  ->withRouting(
    web: __DIR__ . '/../routes/web.php',
    commands: __DIR__ . '/../routes/console.php',
    health: '/up',
  )
  ->withMiddleware(function (Middleware $middleware) {
    // Tambahkan trust proxies untuk HTTPS
    $middleware->trustProxies(at: '*');
    
    $middleware->web([
        LocaleMiddleware::class,
        ApiAuth::class,
    ]);
    // $middleware->api([
    // ]);
    $middleware->alias([
      'api.user.auth' => ApiUserAuth::class,
      'permission.check' => UserPermission::class,
    ]);
  })
  ->withExceptions(function (Exceptions $exceptions) {
    //
  })->create();