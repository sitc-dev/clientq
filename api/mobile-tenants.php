<?php
require_once __DIR__ . '/../src/php/config.php';
require_once __DIR__ . '/../lib/mobile-directory.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');
requirePlatformHost(true);
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}
$query = $_GET['q'] ?? '';
$industry = $_GET['industry'] ?? '';
$page = $_GET['page'] ?? '1';
if (!is_string($query) || !is_string($industry) || !is_string($page) || !ctype_digit($page)) {
    http_response_code(422);
    echo json_encode(['error' => 'Choose a valid search, industry, and page.']);
    exit;
}
try {
    $result = mobileDirectorySearch(getDB(), trim($query), $industry, (int)$page);
    foreach ($result['tenants'] as &$tenant) {
        $tenant['id'] = (int)$tenant['id'];
        if (!isset(MOBILE_INDUSTRIES[$tenant['industry']])) {
            throw new RuntimeException('Invalid directory industry.');
        }
        $tenant['industry_label'] = MOBILE_INDUSTRIES[$tenant['industry']];
        $tenant['url'] = tenantUrl($tenant['slug']);
    }
    unset($tenant);
    $result['industries'] = array_map(
        static fn($id, $label) => ['id' => $id, 'label' => $label],
        array_keys(MOBILE_INDUSTRIES), array_values(MOBILE_INDUSTRIES)
    );
    echo json_encode($result, JSON_THROW_ON_ERROR);
} catch (InvalidArgumentException $e) {
    http_response_code(422);
    echo json_encode(['error' => $e->getMessage()]);
} catch (Throwable $e) {
    clientqLog('ClientQ mobile directory failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'The tenant directory is temporarily unavailable.']);
}
