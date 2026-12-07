<?php
session_start();
require_once __DIR__ . '/../../src/php/config.php';
require_once __DIR__ . '/../../lib/mobile-auth.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');
$tenant = requireTenant(true);
$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'POST'], true)) {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}
try {
    if ($method === 'GET') {
        $staff = getSessionStaff();
        if ($staff === null) {
            http_response_code(401);
            echo json_encode(['error' => 'Not authenticated.']);
            exit;
        }
        echo json_encode(['csrf_token' => platformCsrfToken(), 'role' => $staff['role']]);
        exit;
    }
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input) || !is_string($input['action'] ?? null)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request body.']);
        exit;
    }
    $db = getTenantDB();
    if ($input['action'] === 'login') {
        $email = is_string($input['email'] ?? null) ? strtolower(trim($input['email'])) : '';
        $password = is_string($input['password'] ?? null) ? $input['password'] : '';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '' || strlen($password) > 4096) {
            throw new InvalidArgumentException('Enter your email address and password.');
        }
        $staff = authenticateStaff($db, $email, $password);
        if ($staff === null) {
            clientqLogFailedLogin($email, 'tenant_staff', 'invalid_credentials', (string)$tenant['slug']);
            throw new DomainException('Invalid email or password.');
        }
        if (!empty($staff['must_change_password'])) {
            startStaffSession($staff, (int)$tenant['id']);
            echo json_encode(['success' => true, 'password_change_required' => true]);
            exit;
        }
        $token = mobileIssueDeviceToken($db, $staff, is_string($input['device_id'] ?? null) ? $input['device_id'] : '');
        startStaffSession($staff, (int)$tenant['id']);
        $_SESSION['mobile_device_hash'] = mobileDeviceTokenHash($token);
        echo json_encode(['success' => true, 'device_token' => $token, 'role' => $staff['role']]);
        exit;
    }
    if ($input['action'] === 'create') {
        $staff = getSessionStaff();
        if ($staff === null) {
            http_response_code(401);
            echo json_encode(['error' => 'Not authenticated.']);
            exit;
        }
        if (!verifyPlatformCsrfToken(is_string($input['csrf_token'] ?? null) ? $input['csrf_token'] : null)) {
            http_response_code(403);
            echo json_encode(['error' => 'Expired website session. Refresh and sign in again.']);
            exit;
        }
        $token = mobileIssueDeviceToken($db, $staff, is_string($input['device_id'] ?? null) ? $input['device_id'] : '');
        $_SESSION['mobile_device_hash'] = mobileDeviceTokenHash($token);
        echo json_encode(['success' => true, 'device_token' => $token]);
        exit;
    }
    if (!in_array($input['action'], ['restore', 'revoke'], true)) {
        throw new InvalidArgumentException('Choose a valid mobile session action.');
    }
    $authorization = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/^Bearer ([A-Za-z0-9_-]{43})$/D', $authorization, $matches)) {
        http_response_code(401);
        echo json_encode(['error' => 'Not authenticated.']);
        exit;
    }
    $hash = mobileDeviceTokenHash($matches[1]);
    if ($input['action'] === 'revoke') {
        if (!mobileRevokeDeviceHash($db, $hash)) {
            http_response_code(401);
            echo json_encode(['error' => 'Device sign-in is no longer valid.']);
            exit;
        }
        if (($_SESSION['mobile_device_hash'] ?? null) === $hash) {
            session_unset();
            session_destroy();
        }
        echo json_encode(['success' => true]);
        exit;
    }
    $staff = mobileAuthenticateDevice($db, $matches[1]);
    if ($staff === null) {
        http_response_code(401);
        echo json_encode(['error' => 'Device sign-in is no longer valid. Sign in again.']);
        exit;
    }
    startStaffSession($staff, (int)$tenant['id']);
    $_SESSION['mobile_device_hash'] = $hash;
    echo json_encode(['success' => true, 'role' => $staff['role']]);
} catch (InvalidArgumentException $e) {
    http_response_code(422);
    echo json_encode(['error' => $e->getMessage()]);
} catch (DomainException $e) {
    http_response_code(401);
    echo json_encode(['error' => $e->getMessage()]);
} catch (Throwable $e) {
    clientqLog('ClientQ mobile session failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Device sign-in could not be completed. Please try again.']);
}
