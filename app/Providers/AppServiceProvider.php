<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap any application services.
   */
  public function boot(): void
  {

    if (env('APP_ENV') === 'production') {
      URL::forceScheme('https');
    }

    Vite::useStyleTagAttributes(function (?string $src, string $url, ?array $chunk, ?array $manifest) {
      if ($src !== null) {
        return [
          'class' => preg_match("/(resources\/assets\/vendor\/scss\/(rtl\/)?core)-?.*/i", $src) ? 'template-customizer-core-css' :
                    (preg_match("/(resources\/assets\/vendor\/scss\/(rtl\/)?theme)-?.*/i", $src) ? 'template-customizer-theme-css' : '')
        ];
      }
      return [];
    });

    View::composer('*', function ($view) {
      $view->with([
        'API_URL_OSS'           => config('app.API_URL_OSS'),
        'API_BACKEND_OSS'       => config('app.API_BACKEND_OSS'),
        'API_BACKEND_HRIS'      => config('app.API_BACKEND_HRIS'),
        'API_BACKEND_SEMENTAUN' => config('app.API_BACKEND_SEMENTAUN'),
        'API_BACKEND_PRESENCE'  => config('app.API_BACKEND_PRESENCE'),
        'portalLink'            => config('app.PORTAL_LINK'),
        'ossLink'               => config('app.OSS_LINK'),
        'hrisLink'              => config('app.HRIS_LINK'),
        'CloverLink'            => config('app.CLOVER_LINK'),
      ]);
    });
  }
}
