<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Routing\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

use App\Helpers\Helpers;

use Illuminate\Support\Str;

use stdClass;

class MenuServiceProvider extends ServiceProvider
{
  /**
   * Register services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap services.
   */
  public function boot(): void
  {
    View::composer('*', function ($view) {
      $user = json_decode(request()->cookie('user'));
      if (!$user) {
          return;
      }

      $cacheKey = 'menu_data_' . Str::lower(str_replace(' ', '_', $user->roleName));
      $rawData = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($user) {
          return Helpers::curlPost(config('app.API_BACKEND_OSS') . '/api/v1/dashboard/menu', [
              'UserId' => $user->userId,
          ]) ?? ['data' => []];
      });
      $permissions = collect($rawData['data'])
          ->flatMap(function ($item) {
              return collect($item['submenu'])->pluck('id_detail');
          })
          ->values();

      if (!Cookie::has('permissions')) {
        Cookie::queue('permissions', json_encode($permissions), 60*24);
      }

      $menu = $rawData['data'];
      // $menu = [];

      // foreach ($rawData as $group) {
      //     foreach ($group as $item) {
      //         $master = $item['menu_master'];
      //         $detail = $item['menu_detail'];

      //         $slug = Str::slug($master['name']);
      //         $icon = 'menu-icon tf-icons ti ti-dashboard';

      //         if (!isset($menu[$master['id']])) {
      //             $menu[$master['id']] = [
      //                 'name' => $master['name'],
      //                 'icon' => $icon,
      //                 'slug' => $slug,
      //                 'submenu' => []
      //             ];
      //         }

      //         $menu[$master['id']]['submenu'][] = [
      //             'url' => $detail['url_detail'],
      //             'name' => $detail['detail_name'],
      //             'slug' => $slug . '-' . Str::slug($detail['detail_name'])
      //         ];
      //     }
      // }

      $menu = json_decode(json_encode(array_values($menu)), false);

      $addMenu = json_decode(File::get(resource_path('menu/verticalMenu.json')));
      $verticalMenuData = (object)[
          'menu' => array_merge($menu, $addMenu->menu ?? [])
      ];

      $horizontalMenuJson = File::get(resource_path('menu/horizontalMenu.json'));
      $horizontalMenuData = json_decode($horizontalMenuJson);

      $view->with('menuData', [$verticalMenuData, $horizontalMenuData]);
    });
  }
}
