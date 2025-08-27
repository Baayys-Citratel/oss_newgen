<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Helpers\Helpers;

class OssModuleViewTest extends TestCase
{
    protected $token = null;
    protected $userData = null;

    protected function setUp(): void
    {
        parent::setUp();
        $this->getApiToken();
    }

    /**
     * Get API token for testing
     */
    protected function getApiToken()
    {
        try {
            // Mock login data - sesuaikan dengan kredensial test yang valid
            $loginData = [
                'username' => 'test_user', // sesuaikan dengan username test
                'password' => 'test_password', // sesuaikan dengan password test
                'apkVersion' => '1.0.0'
            ];

            // Simulasi login untuk mendapatkan token
            // Jika API_BACKEND_HRIS tidak tersedia, gunakan token dummy
            if (config('app.API_BACKEND_HRIS')) {
                $response = Helpers::curlPost(config('app.API_BACKEND_HRIS') . '/api/v1/auth/login', $loginData);
                if (isset($response['data']['token'])) {
                    $this->token = $response['data']['token'];
                    $this->userData = json_encode($response['data']);
                }
            }

            // Fallback: gunakan token dummy untuk testing
            if (!$this->token) {
                $this->token = 'dummy_test_token_for_testing_purposes';
                $this->userData = json_encode([
                    'id' => 1,
                    'username' => 'test_user',
                    'name' => 'Test User',
                    'email' => 'test@example.com',
                    'token' => $this->token
                ]);
            }
        } catch (\Exception $e) {
            // Jika gagal, gunakan token dummy
            $this->token = 'dummy_test_token_for_testing_purposes';
            $this->userData = json_encode([
                'id' => 1,
                'username' => 'test_user',
                'name' => 'Test User',
                'email' => 'test@example.com',
                'token' => $this->token
            ]);
        }
    }

    /**
     * Test basic application functionality without auth
     */
    public function test_basic_application_functionality()
    {
        // Test that the application can handle basic requests
        $response = $this->get('/test-404');
        $response->assertStatus(404);

        $response = $this->get('/test-500');
        $response->assertStatus(500);

        $response = $this->get('/test-503');
        $response->assertStatus(503);
    }
}
