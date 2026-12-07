<?php
/**
 * Admin Logout
 */
session_start();
if (isset($_SESSION['mobile_device_hash'])) {
    require_once __DIR__ . '/../src/php/config.php';
    try {
        if ((int)($_SESSION['business_id'] ?? 0) === tenantId()) {
            mobileRevokeDeviceHash(getTenantDB(), $_SESSION['mobile_device_hash']);
        }
    } catch (Throwable $e) {
        clientqLog('ClientQ mobile logout failed: ' . $e->getMessage());
        http_response_code(500);
        exit('Sign-out could not be completed. Please try again.');
    }
}
session_unset();
session_destroy();
header('Location: login');
exit;
