<?php
use PHPUnit\Framework\TestCase;
require_once dirname(__DIR__) . '/lib/mobile-auth.php';

final class MobileAuthTestPDO extends PDO {
    public function prepare(string $query, array $options = []): PDOStatement|false {
        return parent::prepare(str_replace(' FOR UPDATE', '', $query), $options);
    }
}

final class MobileAuthTest extends TestCase {
    private const DEVICE = '10000000-0000-4000-8000-000000000001';

    private function database(): PDO {
        $db = new MobileAuthTestPDO('sqlite::memory:', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $db->exec("CREATE TABLE staff (id INTEGER PRIMARY KEY, password_version INTEGER, is_active INTEGER, must_change_password INTEGER, role TEXT);
            INSERT INTO staff VALUES (1, 0, 1, 0, 'staff');
            CREATE TABLE mobile_staff_tokens (token_hash TEXT PRIMARY KEY, staff_id INTEGER, password_version INTEGER, device_id TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP, last_used_at TEXT DEFAULT CURRENT_TIMESTAMP, UNIQUE(staff_id, device_id));");
        return $db;
    }

    public function testCredentialIsHashedAndRestoresOnlyItsOwnTenantWithoutTimeExpiry(): void {
        $db = $this->database();
        $token = mobileIssueDeviceToken($db, ['id' => 1, 'password_version' => 0], self::DEVICE);
        self::assertSame(hash('sha256', $token), $db->query('SELECT token_hash FROM mobile_staff_tokens')->fetchColumn());
        $db->exec("UPDATE mobile_staff_tokens SET created_at = '2000-01-01 00:00:00', last_used_at = '2000-01-01 00:00:00'");
        self::assertSame('staff', mobileAuthenticateDevice($db, $token)['role']);
        self::assertNull(mobileAuthenticateDevice($this->database(), $token));
    }

    public function testReissuingAndLoggingOutRevokePreviouslyRestoredSessions(): void {
        $db = $this->database();
        $actor = ['id' => 1, 'password_version' => 0];
        $first = mobileIssueDeviceToken($db, $actor, self::DEVICE);
        $second = mobileIssueDeviceToken($db, $actor, self::DEVICE);
        self::assertNull(mobileAuthenticateDevice($db, $first));
        self::assertFalse(mobileDeviceSessionValid($db, mobileDeviceTokenHash($first), $actor));
        self::assertTrue(mobileDeviceSessionValid($db, mobileDeviceTokenHash($second), $actor));
        self::assertTrue(mobileRevokeDeviceHash($db, mobileDeviceTokenHash($second)));
        self::assertFalse(mobileDeviceSessionValid($db, mobileDeviceTokenHash($second), $actor));
        self::assertNull(mobileAuthenticateDevice($db, $second));
    }

    public function testPasswordChangesAndDeactivationInvalidateDeviceLogin(): void {
        foreach (['password_version = 1', 'is_active = 0', 'must_change_password = 1'] as $change) {
            $db = $this->database();
            $token = mobileIssueDeviceToken($db, ['id' => 1, 'password_version' => 0], self::DEVICE);
            $db->exec('UPDATE staff SET ' . $change);
            self::assertNull(mobileAuthenticateDevice($db, $token));
        }
    }

    public function testFreshRoleIsLoadedOnRestoreAndStaleSessionsCannotIssueCredentials(): void {
        $db = $this->database();
        $token = mobileIssueDeviceToken($db, ['id' => 1, 'password_version' => 0], self::DEVICE);
        $db->exec("UPDATE staff SET role = 'owner'");
        self::assertSame('owner', mobileAuthenticateDevice($db, $token)['role']);
        $db->exec('UPDATE staff SET password_version = 1');
        $this->expectException(DomainException::class);
        mobileIssueDeviceToken($db, ['id' => 1, 'password_version' => 0], self::DEVICE);
    }
}
