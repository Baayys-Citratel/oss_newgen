<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Route::macro('perm', function ($methods, $uri, $action, $permId = null) {
            if ($permId) {
                return Route::match($methods, $uri, $action)->middleware("permission.check:$permId");
            }
            return Route::match($methods, $uri, $action);
        });

        parent::boot();
    }
}
