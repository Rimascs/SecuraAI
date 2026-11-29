<?php
// Trusted local operator only. Verify the requester's identity separately.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Access denied.'); }
require_once dirname(__DIR__) . '/config/database.php';
echo "Confirm the requester's identity before issuing a code.
Account email: ";
$email = trim((string) fgets(STDIN));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) { exit("Invalid email.
"); }
echo "Identity verified? Type YES: ";
if (trim((string) fgets(STDIN)) !== 'YES') { exit("Cancelled.
"); }
try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND status = 'approved'");
    $stmt->execute([$email]);
    $id = $stmt->fetchColumn();
    if (!$id) { exit("No eligible account.
"); }
    $code = bin2hex(random_bytes(32));
    $stmt = $pdo->prepare("INSERT INTO password_recovery (user_id, token_hash, expires_at) VALUES (?, ?, UTC_TIMESTAMP() + INTERVAL 15 MINUTE) ON DUPLICATE KEY UPDATE token_hash = VALUES(token_hash), expires_at = VALUES(expires_at)");
    $stmt->execute([$id, hash('sha256', $code)]);
    echo "One-time recovery code (expires in 15 minutes): " . $code . "
Deliver privately to the verified account owner.
";
} catch (Throwable $e) { error_log('SecuraAI: Recovery issuance failed.'); exit("Recovery issuance failed. Check database migration.
"); }
