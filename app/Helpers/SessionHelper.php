<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;

class SessionHelper
{
    /**
     * Get all active users from session files.
     * @return array
     */
    public static function getAllActiveUsers()
    {
        $users = [];
        $sessionPath = storage_path('framework/sessions');
        $files = File::files($sessionPath);

        foreach ($files as $file) {
            $content = File::get($file->getRealPath());
            $data = @unserialize($content);
            if (!$data || !is_array($data)) continue;

            // Laravel default: user data in key 'login_web_' . guard
            foreach ($data as $key => $value) {
                // Custom: if user info stored in 'user' key (as in your session)
                if ($key === 'user') {
                    $user = is_array($value) ? $value : @json_decode($value, true);
                    if (is_array($user) && isset($user['karyawanName'])) {
                        $users[$user['karyawanName']] = $user;
                    }
                }
            }
        }

        return array_values($users);
    }
}
