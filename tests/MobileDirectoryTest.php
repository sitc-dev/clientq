<?php
use PHPUnit\Framework\TestCase;
require_once dirname(__DIR__) . '/lib/mobile-directory.php';

final class MobileDirectoryTest extends TestCase {
    private function database(): PDO {
        $db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $db->exec('CREATE TABLE businesses (id INTEGER PRIMARY KEY, name TEXT, slug TEXT, industry TEXT, is_active INTEGER, is_publicly_listed INTEGER, owner_email TEXT)');
        $insert = $db->prepare('INSERT INTO businesses VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach ([
            [1, 'Northside Barber', 'northside', 'barbershop', 1, 1],
            [2, 'Private Salon', 'private', 'salon', 1, 0],
            [3, 'Closed Barber', 'closed', 'barbershop', 0, 1],
            [4, 'Open Salon', 'open-salon', 'salon', 1, 1],
            [5, '100% Style', 'style', 'salon', 1, 1],
        ] as $row) {
            $insert->execute([...$row, 'fictional@example.com']);
        }
        return $db;
    }

    public function testOnlyOptedInActiveTenantsAreReturnedWithoutPrivateFields(): void {
        $result = mobileDirectorySearch($this->database(), '', '', 1);
        self::assertSame(3, $result['total']);
        self::assertSame([5, 1, 4], array_column($result['tenants'], 'id'));
        self::assertArrayNotHasKey('owner_email', $result['tenants'][0]);
        self::assertSame([1], array_column(mobileDirectorySearch($this->database(), '', 'barbershop', 1)['tenants'], 'id'));
    }

    public function testSearchMatchesNamesAndSlugsWithoutTreatingWildcardsAsPatterns(): void {
        self::assertSame([4], array_column(mobileDirectorySearch($this->database(), 'open-salon', '', 1)['tenants'], 'id'));
        self::assertSame([5], array_column(mobileDirectorySearch($this->database(), '%', '', 1)['tenants'], 'id'));
        self::assertSame([], mobileDirectorySearch($this->database(), '_', '', 1)['tenants']);
    }

    public function testUnknownIndustryIsRejected(): void {
        $this->expectException(InvalidArgumentException::class);
        mobileDirectorySearch($this->database(), '', 'unknown-industry', 1);
    }

    public function testPaginationDoesNotSkipOrRepeatTenants(): void {
        $db = $this->database();
        $stmt = $db->prepare("INSERT INTO businesses VALUES (?, ?, ?, 'barbershop', 1, 1, '')");
        for ($id = 10; $id < 38; $id++) {
            $stmt->execute([$id, 'Test Barber ' . $id, 'test-' . $id]);
        }
        $first = mobileDirectorySearch($db, '', 'barbershop', 1);
        $second = mobileDirectorySearch($db, '', 'barbershop', 2);
        self::assertCount(25, $first['tenants']);
        self::assertCount(4, $second['tenants']);
        self::assertSame([], array_intersect(array_column($first['tenants'], 'id'), array_column($second['tenants'], 'id')));
    }
}
