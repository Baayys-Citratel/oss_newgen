<?php

namespace App\Http\Controllers\oss_module\home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\Helpers;
use App\Helpers\SessionHelper;
use App\Events\DashboardUpdated;

class homeController extends Controller
{
  public function index(){
    // Simple greeting logic
    $hour = date('H');
    $greetings = [
        'morning' => ['Selamat Pagi', 'ti-sun'],
        'afternoon' => ['Selamat Siang', 'ti-sun'],
        'evening' => ['Selamat Sore', 'ti-sunset'],
        'night' => ['Selamat Malam', 'ti-moon']
    ];

    if ($hour >= 5 && $hour < 12) $time = 'morning';
    elseif ($hour >= 12 && $hour < 15) $time = 'afternoon';
    elseif ($hour >= 15 && $hour < 18) $time = 'evening';
    else $time = 'night';

    $greeting = $greetings[$time][0];
    $icon = $greetings[$time][1];

    // Recent activities
    $recentActivities = [
        ['Work Order #WO-001 completed', '2 minutes ago', 'success', 'ti-check'],
        ['New user registered', '5 minutes ago', 'info', 'ti-user-plus'],
        ['System maintenance scheduled', '1 hour ago', 'warning', 'ti-tools'],
        ['Project deadline updated', '2 hours ago', 'primary', 'ti-calendar'],
        ['Backup completed', '3 hours ago', 'success', 'ti-database']
    ];

    $activeUsers = SessionHelper::getAllActiveUsers();
    return view('content.oss_module.home.index', compact(
      'greeting',
      'icon',
      'recentActivities',
      'activeUsers',
    ));
  }

  function getData(){
    try {
      $datas = Helpers::curlGet(config('app.API_BACKEND_OSS'). '/api/v1/dashboard/onboarding')['data'];

      $colorMap = [
        'done'       => '#28a745',
        'pending'    => '#ffc107',
        'cancel'     => '#dc3545',
        'reschedule' => '#17a2b8',
        'progress'   => '#007bff',
        'btn'        => '#6610f2',
        'no_status'  => '#6c757d',
        'wo'         => '#20c997',
        'wo_all'     => '#343a40',
        'drop'       => '#fd7e14',
        'not_assign' => '#6f42c1',
      ];

      $workOrders['wo'] = collect($datas['wo'])
          ->filter(fn($_, $k) => str_starts_with($k, 'total_'))
          ->map(function ($v, $k) use ($datas, $colorMap) {
              $key = substr($k, 6);
              $total = (int) $v;
              $totalAll = (int) ($datas['wo']['total_wo_all'] ?? 1); // Hindari bagi 0

              $persen = isset($datas['wo']["persen_{$key}"])
                  ? (float) $datas['wo']["persen_{$key}"]
                  : ($totalAll > 0 ? round(($total / $totalAll) * 100, 1) : 0);

              return [
                  'name'   => $key,
                  'total'  => $total,
                  'persen' => $persen,
                  'color'  => $colorMap[$key] ?? '#999999', // default abu-abu
              ];
          })
          ->values()
          ->all();

      unset($datas['wo']);
      $datas = array_merge($datas, $workOrders);

      return response()->json($datas, 200);
    } catch (\Throwable $th) {
      $res = [
        'status' => 'error',
        'message' => 'Gagal mengambil data dashboard',
        'error' => $th->getMessage(). ' at line ' . $th->getLine(),
      ];
      return response()->json($res, 500);
    }
  }
}
