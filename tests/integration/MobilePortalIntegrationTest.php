<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/fixtures/mobile-tenant.php';

final class MobilePortalIntegrationTest extends TestCase {
    private MobileTestTenant $tenant;
    private array $cookies = [];
    private array $extraTenants = [];

    protected function setUp(): void {
        if (getenv('CLIENTQ_RUN_INTEGRATION_TESTS') !== '1' || DB_HOST !== 'db') {
            self::markTestSkipped('Run against the local Docker integration database.');
        }
        $this->tenant = new MobileTestTenant();
    }

    protected function tearDown(): void {
        foreach ($this->cookies as $file) {
            unlink($file);
        }
        foreach ($this->extraTenants as $tenant) {
            MobileTestTenant::remove($tenant->slug);
        }
        if (isset($this->tenant)) {
            MobileTestTenant::remove($this->tenant->slug);
        }
    }

    private function request(string $method, string $path, string $jar = 'owner', ?array $body = null,
        ?string $token = null, bool $platform = false, ?string $slug = null): array {
        $this->cookies[$jar] ??= tempnam(sys_get_temp_dir(), 'clientq-mobile-cookie-');
        $headers = ['Host: ' . ($platform ? BASE_DOMAIN : ($slug ?? $this->tenant->slug) . '.' . BASE_DOMAIN) . ':8080'];
        if ($token !== null) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }
        $curl = curl_init((getenv('CLIENTQ_MOBILE_TEST_URL') ?: 'http://127.0.0.1') . $path);
        $options = [CURLOPT_CUSTOMREQUEST => $method, CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEFILE => $this->cookies[$jar], CURLOPT_COOKIEJAR => $this->cookies[$jar],
            CURLOPT_TIMEOUT => 20];
        if ($body !== null) {
            if ($path === '/admin/login') {
                $headers[] = 'Content-Type: application/x-www-form-urlencoded';
                $options[CURLOPT_POSTFIELDS] = http_build_query($body);
            } else {
                $headers[] = 'Content-Type: application/json';
                $options[CURLOPT_POSTFIELDS] = json_encode($body, JSON_THROW_ON_ERROR);
            }
        }
        $options[CURLOPT_HTTPHEADER] = $headers;
        curl_setopt_array($curl, $options);
        $response = curl_exec($curl);
        if ($response === false) {
            self::fail(curl_error($curl));
        }
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        curl_close($curl);
        return ['status' => $status, 'body' => $response, 'json' => json_decode($response, true)];
    }

    private function login(string $role = 'owner'): string {
        $response = $this->request('POST', '/admin/login', $role,
            ['email' => $role . '-mobile@example.test', 'password' => 'MobileFixture!2345']);
        self::assertSame(302, $response['status']);
        $session = $this->request('GET', '/admin/api/mobile-session', $role);
        self::assertSame(200, $session['status']);
        self::assertSame($role, $session['json']['role']);
        return $session['json']['csrf_token'];
    }

    private function issue(): string {
        $csrf = $this->login();
        $response = $this->request('POST', '/admin/api/mobile-session', 'owner', [
            'action' => 'create', 'csrf_token' => $csrf, 'device_id' => '11111111-2222-4333-8444-555555555555',
        ]);
        self::assertSame(200, $response['status']);
        self::assertMatchesRegularExpression('/^[A-Za-z0-9_-]{43}$/D', $response['json']['device_token']);
        return $response['json']['device_token'];
    }

    public function testDirectoryRequiresOwnerOptInAndPreservesTenantOrigin(): void {
        $path = '/api/mobile-tenants?q=' . $this->tenant->slug . '&industry=barbershop';
        self::assertSame(0, $this->request('GET', $path, platform: true)['json']['total']);
        self::assertSame(401, $this->request('POST', '/admin/api/mobile-directory', body: [])['status']);
        $staffCsrf = $this->login('staff');
        self::assertSame(403, $this->request('POST', '/admin/api/mobile-directory', 'staff',
            ['csrf_token' => $staffCsrf, 'industry' => 'barbershop', 'is_publicly_listed' => true])['status']);
        $csrf = $this->login();
        $input = ['csrf_token' => $csrf, 'industry' => 'barbershop', 'is_publicly_listed' => true];
        self::assertSame(403, $this->request('POST', '/admin/api/mobile-directory',
            body: array_replace($input, ['csrf_token' => 'wrong']))['status']);
        self::assertSame(200, $this->request('POST', '/admin/api/mobile-directory', body: $input)['status']);
        $directory = $this->request('GET', $path, platform: true);
        self::assertSame(1, $directory['json']['total']);
        self::assertSame('http://' . $this->tenant->slug . '.' . BASE_DOMAIN . ':8080/', $directory['json']['tenants'][0]['url']);
        self::assertArrayNotHasKey('owner_email', $directory['json']['tenants'][0]);
        self::assertSame(0, $this->request('GET', str_replace('barbershop', 'healthcare', $path), platform: true)['json']['total']);
        self::assertSame(200, $this->request('POST', '/admin/api/mobile-directory',
            body: array_replace($input, ['is_publicly_listed' => false]))['status']);
        self::assertSame(0, $this->request('GET', $path, platform: true)['json']['total']);
    }

    public function testDeviceRestoreHasNoTimeExpiryAndLogoutRevokesLiveSessions(): void {
        $token = $this->issue();
        $stored = $this->tenant->db->query('SELECT token_hash FROM mobile_staff_tokens')->fetchColumn();
        self::assertSame(hash('sha256', $token), $stored);
        $this->tenant->db->exec("UPDATE mobile_staff_tokens SET created_at = '2001-01-01', last_used_at = '2001-01-01'");
        self::assertSame(200, $this->request('POST', '/admin/api/mobile-session', 'restored',
            ['action' => 'restore'], $token)['status']);
        $dashboard = $this->request('GET', '/admin/dashboard', 'restored');
        self::assertSame(200, $dashboard['status']);
        self::assertStringContainsString('href="staff"', $dashboard['body']);
        self::assertSame(200, $this->request('POST', '/admin/api/mobile-session', 'revoker',
            ['action' => 'revoke'], $token)['status']);
        self::assertSame(401, $this->request('GET', '/admin/api/mobile-session', 'restored')['status']);
        self::assertSame(401, $this->request('POST', '/admin/api/mobile-session', 'new',
            ['action' => 'restore'], $token)['status']);
    }

    public function testNativeLoginAuthenticatesRolesAndRequiresFirstPasswordChange(): void {
        $input = ['action' => 'login', 'email' => 'staff-mobile@example.test',
            'password' => 'wrong', 'device_id' => '11111111-2222-4333-8444-555555555555'];
        self::assertSame(401, $this->request('POST', '/admin/api/mobile-session', body: $input)['status']);
        self::assertSame(0, (int)$this->tenant->db->query('SELECT COUNT(*) FROM mobile_staff_tokens')->fetchColumn());
        foreach (['staff', 'manager', 'owner'] as $role) {
            $input['email'] = $role . '-mobile@example.test';
            $input['password'] = 'MobileFixture!2345';
            $result = $this->request('POST', '/admin/api/mobile-session', $role, $input);
            self::assertSame(200, $result['status']);
            self::assertSame($role, $result['json']['role']);
            self::assertMatchesRegularExpression('/^[A-Za-z0-9_-]{43}$/D', $result['json']['device_token']);
            self::assertSame(200, $this->request('GET', '/admin/dashboard', $role)['status']);
        }
        $this->tenant->db->exec('DELETE FROM mobile_staff_tokens');
        $this->tenant->db->exec("UPDATE staff SET must_change_password = 1 WHERE role = 'owner'");
        $result = $this->request('POST', '/admin/api/mobile-session', 'invited', $input);
        self::assertSame(200, $result['status']);
        self::assertTrue($result['json']['password_change_required']);
        self::assertArrayNotHasKey('device_token', $result['json']);
        self::assertSame(0, (int)$this->tenant->db->query('SELECT COUNT(*) FROM mobile_staff_tokens')->fetchColumn());
        self::assertSame(302, $this->request('GET', '/admin/dashboard', 'invited')['status']);
        self::assertSame(200, $this->request('GET', '/admin/set-password', 'invited')['status']);
    }

    public function testDeviceCredentialsAreTenantBoundAndPasswordChangesInvalidateThem(): void {
        $token = $this->issue();
        $other = new MobileTestTenant();
        $this->extraTenants[] = $other;
        self::assertSame(401, $this->request('POST', '/admin/api/mobile-session', 'other',
            ['action' => 'restore'], $token, slug: $other->slug)['status']);
        self::assertSame(200, $this->request('POST', '/admin/api/mobile-session', 'restored',
            ['action' => 'restore'], $token)['status']);
        $this->tenant->db->exec("UPDATE staff SET password_version = password_version + 1 WHERE role = 'owner'");
        self::assertSame(401, $this->request('GET', '/admin/api/mobile-session', 'restored')['status']);
        self::assertSame(401, $this->request('POST', '/admin/api/mobile-session', 'new',
            ['action' => 'restore'], $token)['status']);
        $this->login('staff');
        $staffPage = $this->request('GET', '/admin/dashboard', 'staff');
        self::assertStringNotContainsString('href="staff"', $staffPage['body']);
    }
}
