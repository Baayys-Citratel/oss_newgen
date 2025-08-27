<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Helpers\Helpers;

class LoginCover extends Controller
{
    protected array $cookieName;

    public function __construct()
    {
        $this->cookieName = [
            'user',
            'api_token',
            'has_access_before',
            'permissions',
        ];
    }

    public function index()
    {
        return view('content.authentications.auth-login-cover', [
            'pageConfigs' => ['myLayout' => 'blank']
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'username'    => 'required|string',
            'password'    => 'required|string',
            'apkVersion'  => 'required|string',
        ]);

        try {
            $responseData = Helpers::curlPost(config('app.API_BACKEND_HRIS') . '/api/v1/auth/login', $request->all())['data'];

            if (!isset($responseData['token'])) {
                return response()->json(['success' => false, 'message' => 'Login gagal'], 401);
            }

            $minutes = 60 * 24; // 1 day

            // Set cookie key-value pairs
            $cookies = [
                'user'              => json_encode($responseData),
                'api_token'         => $responseData['token'],
                'has_access_before' => 1
            ];

            // Build the response and attach cookies
            $response = response()->json(['success' => true, 'user' => $responseData]);

            foreach ($cookies as $key => $value) {
                $duration = $key === 'has_access_before' ? 60*24*30 : $minutes;

                $response->headers->setCookie(
                    cookie(
                        name: $key,
                        value: $value,
                        minutes: $duration,
                        path: '/',
                        domain: null,
                        secure: false,      // false = allow HTTP
                        httpOnly: $key !== 'api_token',     // prevent JS access
                        raw: false,
                        sameSite: 'Lax'
                    )
                );
            }

            return $response;

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 401);
        }
    }

    public function logout(Request $request)
    {
        $response = redirect()->route('login')->with('message', 'Logout berhasil');

        foreach ($this->cookieName as $cookie) {
            $response->headers->setCookie(Cookie::forget($cookie));
        }

        return $response;
    }
}
