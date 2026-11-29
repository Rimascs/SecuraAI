<?php
require_once dirname(__DIR__) . '/config/database.php';
function current_user_session(): bool {
    if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id']) || !is_string($_SESSION['user_auth_fingerprint'] ?? null)) { return false; }
    $stmt = getDBConnection()->prepare("SELECT password FROM users WHERE id = ? AND status = 'approved'");
    $stmt->execute([$_SESSION['user_id']]);
    $hash = $stmt->fetchColumn();
    if (is_string($hash) && hash_equals(hash('sha256', $hash), $_SESSION['user_auth_fingerprint'])) { return true; }
    unset($_SESSION['logged_in'], $_SESSION['user_id'], $_SESSION['user_auth_fingerprint'], $_SESSION['username'], $_SESSION['email'], $_SESSION['full_name']);
    return false;
}
