<?php
session_start();
require_once __DIR__ . '/../../src/php/config.php';
require_once __DIR__ . '/../../lib/mobile-directory.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');
$tenant = requireTenant(true);
$staff = getSessionStaff();
if ($staff === null || $staff['role'] !== 'owner') {
    http_response_code($staff === null ? 401 : 403);
    echo json_encode(['error' => $staff === null ? 'Not authenticated.' : 'Owner access is required.']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request body.']);
    exit;
}
if (!verifyPlatformCsrfToken(is_string($input['csrf_token'] ?? null) ? $input['csrf_token'] : null)) {
    http_response_code(403);
    echo json_encode(['error' => 'Expired website session. Refresh the page.']);
    exit;
}
if (!is_string($input['industry'] ?? null) || !isset(MOBILE_INDUSTRIES[$input['industry']])
    || !is_bool($input['is_publicly_listed'] ?? null)) {
    http_response_code(422);
    echo json_encode(['error' => 'Choose an industry and whether to list this business.']);
    exit;
}
$tenantDb = getTenantDB();
$platformDb = getDB();
try {
    $tenantDb->beginTransaction();
    lockStaffAdministration($tenantDb);
    $current = currentStaffAdministrator($tenantDb, $staff);
    if ($current['role'] !== 'owner') {
        throw new DomainException('Owner access is required.');
    }
    $platformDb->beginTransaction();
    $check = $platformDb->prepare('SELECT id FROM businesses WHERE id = ? AND is_active = 1 FOR UPDATE');
    $check->execute([$tenant['id']]);
    if ($check->fetchColumn() === false) {
        throw new DomainException('This business is no longer active.');
    }
    $update = $platformDb->prepare('UPDATE businesses SET industry = ?, is_publicly_listed = ? WHERE id = ?');
    $update->execute([$input['industry'], (int)$input['is_publicly_listed'], $tenant['id']]);
    $platformDb->commit();
    $tenantDb->commit();
    echo json_encode(['success' => true]);
} catch (Throwable $e) {
    if ($platformDb->inTransaction()) {
        $platformDb->rollBack();
    }
    if ($tenantDb->inTransaction()) {
        $tenantDb->rollBack();
    }
    clientqLog('ClientQ mobile directory update failed: ' . $e->getMessage());
    http_response_code($e instanceof DomainException ? 403 : 500);
    echo json_encode(['error' => $e instanceof DomainException ? $e->getMessage() : 'Directory settings could not be saved. Please try again.']);
}
