<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../src/php/config.php';
if (!in_array(DB_HOST, ['db', 'localhost', '127.0.0.1'], true) && !in_array('--allow-remote', $argv, true)) {
    fwrite(STDERR, "Remote database migration requires explicit --allow-remote. Back up the configured platform and tenants first.\n");
    exit(1);
}
try {
    $platform = getDB();
    $platform->exec(file_get_contents(__DIR__ . '/../database/platform-mobile-directory-migration.sql'));
    $databases = $platform->query('SELECT database_name FROM businesses')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($databases as $database) {
        if (!preg_match('/^clientq_tenant_[a-z0-9_-]+$/D', $database)) {
            throw new RuntimeException('Invalid tenant database configuration.');
        }
        createDatabaseConnection($database)->exec(file_get_contents(__DIR__ . '/../database/tenant-mobile-auth-migration.sql'));
    }
    echo 'Mobile schema installed; existing tenants remain unlisted. Tenant databases updated: ' . count($databases) . "\n";
} catch (Throwable $e) {
    clientqLog('ClientQ mobile migration failed: ' . $e->getMessage());
    fwrite(STDERR, "Mobile migration failed. Check the ClientQ logs.\n");
    exit(1);
}
