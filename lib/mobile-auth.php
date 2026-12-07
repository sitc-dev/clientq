<?php

function mobileDeviceTokenHash(string $token): string {
    if (!preg_match('/^[A-Za-z0-9_-]{43}$/D', $token)) {
        throw new InvalidArgumentException('Invalid device credential.');
    }
    return hash('sha256', $token);
}

function mobileIssueDeviceToken(PDO $db, array $actor, string $deviceId): string {
    if (!preg_match('/^[a-f0-9]{8}-[a-f0-9]{4}-4[a-f0-9]{3}-[89ab][a-f0-9]{3}-[a-f0-9]{12}$/D', $deviceId)) {
        throw new InvalidArgumentException('Invalid device identifier.');
    }
    $db->beginTransaction();
    try {
        $stmt = $db->prepare('SELECT id FROM staff WHERE id = ? AND password_version = ? AND is_active = 1 AND must_change_password = 0 FOR UPDATE');
        $stmt->execute([$actor['id'], $actor['password_version']]);
        if ($stmt->fetchColumn() === false) {
            throw new DomainException('Your account changed. Sign in again.');
        }
        $delete = $db->prepare('DELETE FROM mobile_staff_tokens WHERE staff_id = ? AND device_id = ?');
        $delete->execute([$actor['id'], $deviceId]);
        $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
        $insert = $db->prepare('INSERT INTO mobile_staff_tokens (token_hash, staff_id, password_version, device_id) VALUES (?, ?, ?, ?)');
        $insert->execute([mobileDeviceTokenHash($token), $actor['id'], $actor['password_version'], $deviceId]);
        $db->commit();
        return $token;
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $e;
    }
}

function mobileAuthenticateDevice(PDO $db, string $token): ?array {
    $hash = mobileDeviceTokenHash($token);
    $stmt = $db->prepare('SELECT s.* FROM mobile_staff_tokens t JOIN staff s ON s.id = t.staff_id
        WHERE t.token_hash = ? AND t.password_version = s.password_version AND s.is_active = 1 AND s.must_change_password = 0');
    $stmt->execute([$hash]);
    $staff = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($staff === false) {
        return null;
    }
    $update = $db->prepare('UPDATE mobile_staff_tokens SET last_used_at = CURRENT_TIMESTAMP WHERE token_hash = ?');
    $update->execute([$hash]);
    return $staff;
}

function mobileDeviceSessionValid(PDO $db, string $hash, array $staff): bool {
    $stmt = $db->prepare('SELECT 1 FROM mobile_staff_tokens WHERE token_hash = ? AND staff_id = ? AND password_version = ?');
    $stmt->execute([$hash, $staff['id'], $staff['password_version']]);
    return $stmt->fetchColumn() !== false;
}

function mobileRevokeDeviceHash(PDO $db, string $hash): bool {
    $stmt = $db->prepare('DELETE FROM mobile_staff_tokens WHERE token_hash = ?');
    $stmt->execute([$hash]);
    return $stmt->rowCount() > 0;
}
