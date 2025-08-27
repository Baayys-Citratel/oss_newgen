<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Cookie;

class ApiUserAuth
{
    protected array $listUrlValidate = [
      'portal' => "https://portal.citratel-app.net",
      'oss'    => "https://oss-v2.citratel-app.net",
      'hris'   => "https://hris.citratel-app.net",
      'clover' => "https://clover.citratel-app.net"
    ];
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
      $user = $request->cookie('user');
      $has_access = $request->cookie('has_access_before');

      if (!$user) {
        // Hapus user dari session jika cookie user sudah tidak ada
        $request->session()->forget('user');
        if($has_access){
          return redirect()->route('login')
          ->withCookie(
            Cookie::make('expired', '1', 1, '/login', null, false, false),
          )
          ->withCookie(
            Cookie::make('intended_url', $request->fullUrl(), 5, '/', null, false, true, true)
          );
        } else {
          return redirect()->route('login');
        }
      } else {
        $url = Cookie::get('intended_url');
        if ($url) {
          // Redirect to intended URL if exists
          return redirect($url)->withCookie(Cookie::forget('intended_url'));
        }
        return $next($request);
      }
    }
}
