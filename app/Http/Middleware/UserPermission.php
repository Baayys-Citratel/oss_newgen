<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cookie;

class UserPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $permId): Response
    {
        $permissions = json_decode(Cookie::get('permissions'), true);
        $permId = (int) $permId;
        if($permissions){
          if (in_array($permId, $permissions)) {
            return $next($request);
          }
        }

        return redirect()->to('/')->withCookie(cookie(
          name: 'no_access',
          value: 1,
          minutes: 1,
          path: '/',
          domain: null,
          secure: false,      // false = allow HTTP
          httpOnly: false,     // prevent JS access
          raw: false,
          sameSite: 'Lax'
        ));
    }
}
