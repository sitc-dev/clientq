<?php
require_once dirname(__DIR__, 2) . '/src/php/config.php';
require_once dirname(__DIR__, 2) . '/lib/waitlist-hours.php';

final class MobileTestTenant {
    public string $slug;
    public string $database;
    public int $id;
    public PDO $db;

    public function __construct(bool $listed = false) {
        $this->slug = 'mobile-test-' . bin2hex(random_bytes(6));
        $this->database = self::databaseFor($this->slug);
        $platform = getDB();
        $platform->exec("CREATE DATABASE `{$this->database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        try {
            $this->db = createDatabaseConnection($this->database);
            $this->db->exec(file_get_contents(dirname(__DIR__, 2) . '/database/tenant-schema.sql'));
            $staff = $this->db->prepare(
                'INSERT INTO staff (name, first_name, last_name, goes_by, username, email, password_hash, role)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            foreach (['owner' => 'Alex', 'manager' => 'Jordan', 'staff' => 'Taylor'] as $role => $name) {
                $email = $role . '-mobile@example.test';
                $staff->execute([$name . ' Example', $name, 'Example', $name, $email, $email,
                    password_hash('MobileFixture!2345', PASSWORD_DEFAULT), $role]);
            }
            $date = waitlistNow()->format('Y-m-d');
            $hours = $this->db->prepare(
                "INSERT INTO waitlist_daily_hours (work_date, opening_time, closing_time) VALUES (?, '00:00', '23:59')"
            );
            $hours->execute([$date]);
            $availability = $this->db->prepare(
                "INSERT INTO staff_daily_availability (staff_id, work_date, opening_time, closing_time)
                 SELECT id, ?, '00:00', '23:59' FROM staff"
            );
            $availability->execute([$date]);
            $insert = $platform->prepare(
                "INSERT INTO businesses (name, slug, owner_email, database_name, industry, is_publicly_listed)
                 VALUES ('Android Test Barbers', ?, 'owner-mobile@example.test', ?, 'barbershop', ?)"
            );
            $insert->execute([$this->slug, $this->database, (int)$listed]);
            $this->id = (int)$platform->lastInsertId();
        } catch (Throwable $e) {
            $platform->exec("DROP DATABASE `{$this->database}`");
            throw $e;
        }
    }

    private static function databaseFor(string $slug): string {
        if (!preg_match('/^mobile-test-[a-f0-9]{12}$/D', $slug)) {
            throw new InvalidArgumentException('Invalid mobile fixture slug.');
        }
        return 'clientq_tenant_mobile_' . substr(hash('sha256', $slug), 0, 32);
    }

    public static function remove(string $slug): void {
        $database = self::databaseFor($slug);
        $platform = getDB();
        $check = $platform->prepare(
            "SELECT id FROM businesses WHERE slug = ? AND database_name = ?
             AND name = 'Android Test Barbers' AND owner_email = 'owner-mobile@example.test'"
        );
        $check->execute([$slug, $database]);
        $id = $check->fetchColumn();
        if ($id === false) {
            throw new RuntimeException('Could not confirm ownership of the mobile fixture.');
        }
        $platform->prepare('DELETE FROM businesses WHERE id = ?')->execute([$id]);
        $platform->exec("DROP DATABASE `{$database}`");
    }
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    if (getenv('CLIENTQ_RUN_INTEGRATION_TESTS') !== '1' || DB_HOST !== 'db') {
        throw new RuntimeException('Mobile fixtures require the local integration database.');
    }
    if (($argv[1] ?? '') === 'create') {
        $fixture = new MobileTestTenant(true);
        echo json_encode(['slug' => $fixture->slug], JSON_THROW_ON_ERROR) . "\n";
    } elseif (($argv[1] ?? '') === 'remove' && isset($argv[2])) {
        MobileTestTenant::remove($argv[2]);
        echo "Mobile fixture removed.\n";
    } else {
        throw new InvalidArgumentException('Use create, or remove with the exact fixture slug.');
    }
}
