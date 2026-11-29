<?php
session_start();
header('Cache-Control: no-store');
if (!empty($_SESSION['logged_in'])) { header('Location: dashboard.php'); exit; }
require_once __DIR__ . '/config/database.php';
$error = ''; $info = '';
$_SESSION['fp_csrf'] ??= bin2hex(random_bytes(32));
$csrf = $_SESSION['fp_csrf'];
function fp_clear(): void {
    unset($_SESSION['fp_email'], $_SESSION['fp_code'], $_SESSION['fp_verified'], $_SESSION['fp_flash_info']);
}
function fp_field(string $name): string {
    return is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
}
function fp_lookup(PDO $pdo, string $email, string $code, bool $lock = false) {
    $stmt = $pdo->prepare("SELECT u.id FROM users u JOIN password_recovery p ON p.user_id = u.id WHERE u.email = ? AND u.status = 'approved' AND p.token_hash = ? AND p.expires_at > UTC_TIMESTAMP()" . ($lock ? ' FOR UPDATE' : ''));
    $stmt->execute([$email, hash('sha256', $code)]);
    return $stmt->fetchColumn();
}
if (isset($_GET['cancel'])) { fp_clear(); header('Location: login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, fp_field('csrf_token'))) { http_response_code(403); $error = 'Invalid request. Reload and try again.'; }
    else {
        $step = fp_field('step');
        try {
            if ($step === 'email') {
                $email = trim(fp_field('email'));
                fp_clear();
                if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $error = 'Please enter a valid email address.'; }
                else {
                    $_SESSION['fp_email'] = $email;
                    $_SESSION['fp_flash_info'] = 'If eligible, contact the local administrator to obtain a one-time recovery code after identity verification. No email is sent automatically.';
                    header('Location: forgot-password.php', true, 303); exit;
                }
            } elseif ($step === 'code') {
                $code = strtolower(trim(fp_field('code')));
                $email = $_SESSION['fp_email'] ?? '';
                unset($_SESSION['fp_code'], $_SESSION['fp_verified']);
                $now = time();
                if (($_SESSION['fp_attempt_window'] ?? 0) + 900 <= $now) { $_SESSION['fp_attempt_window'] = $now; $_SESSION['fp_attempts'] = 0; }
                if (($_SESSION['fp_attempts'] ?? 0) >= 5) { $error = 'Too many attempts. Try again later.'; }
                else {
                    $_SESSION['fp_attempts'] = ($_SESSION['fp_attempts'] ?? 0) + 1;
                    if ($email && preg_match('/^[a-f0-9]{64}$/D', $code) && fp_lookup(getDBConnection(), $email, $code)) {
                        session_regenerate_id(true);
                        $_SESSION['fp_code'] = $code;
                        $_SESSION['fp_verified'] = true;
                        header('Location: forgot-password.php', true, 303); exit;
                    }
                    $error = 'Invalid or expired recovery code.';
                }
            } elseif ($step === 'reset') {
                $password = fp_field('password'); $confirm = fp_field('confirm_password');
                if (empty($_SESSION['fp_verified']) || empty($_SESSION['fp_code']) || empty($_SESSION['fp_email'])) { $error = 'Please verify your recovery code first.'; }
                elseif (strlen($password) < 6 || strlen($password) > 72 || strpos($password, "\0") !== false) { $error = 'Password must be 6–72 bytes.'; }
                elseif ($password !== $confirm) { $error = 'Passwords do not match.'; }
                else {
                    $pdo = getDBConnection(); $pdo->beginTransaction();
                    $id = fp_lookup($pdo, $_SESSION['fp_email'], $_SESSION['fp_code'], true);
                    if (!$id) { $pdo->rollBack(); fp_clear(); $error = 'Invalid or expired recovery code. Start again.'; }
                    else {
                        $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
                        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
                        $stmt = $pdo->prepare('DELETE FROM password_recovery WHERE user_id = ?'); $stmt->execute([$id]);
                        $pdo->commit(); fp_clear(); unset($_SESSION['fp_csrf']); session_regenerate_id(true);
                        header('Location: login.php?reset=1', true, 303); exit;
                    }
                }
            }
        } catch (Throwable $e) {
            if (isset($pdo) && $pdo->inTransaction()) { $pdo->rollBack(); }
            error_log('SecuraAI: Password recovery failed.'); $error = 'Recovery unavailable. Contact the local administrator.';
        }
    }
}
$hasEmail = !empty($_SESSION['fp_email']);
$showResetStep = $hasEmail && !empty($_SESSION['fp_verified']);
$showCodeStep = $hasEmail && !$showResetStep;
if (!empty($_SESSION['fp_flash_info'])) { $info = $_SESSION['fp_flash_info']; unset($_SESSION['fp_flash_info']); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - SecuraAI</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php $currentPage = 'login'; include __DIR__ . '/includes/nav.php'; ?>

    <section class="form-container" id="forgot-password-form">
        <div class="form-wrapper" style="max-width: 520px;">
            <h2 class="form-title">Forgot password</h2>
            <p class="form-subtitle">Reset your password in a few steps</p>

            <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($info): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($info); ?></div>
            <?php endif; ?>

            <?php if ($showResetStep): ?>
            <form method="POST" action="forgot-password.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="step" value="reset">
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> New password</label>
                    <input type="password" id="password" name="password" required minlength="6" maxlength="72" placeholder="At least 6 characters" autocomplete="new-password">
                </div>
                <div class="form-group">
                    <label for="confirm_password"><i class="fas fa-lock"></i> Confirm new password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6" maxlength="72" placeholder="Confirm password" autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-save"></i> Save new password
                </button>
            </form>
            <?php elseif ($showCodeStep): ?>
           
            <form method="POST" action="forgot-password.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="step" value="code">
                <div class="form-group">
                    <label for="code"><i class="fas fa-key"></i> Recovery code</label>
                    <input type="text" id="code" name="code" required placeholder="Enter administrator-issued code" autocomplete="one-time-code" minlength="64" maxlength="64">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-check"></i> Verify code
                </button>
            </form>
            <?php else: ?>
            <form method="POST" action="forgot-password.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="step" value="email">
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your account email" value="<?php echo htmlspecialchars(fp_field('email'), ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-paper-plane"></i> Continue
                </button>
            </form>
            <?php endif; ?>

            <div class="form-footer" style="margin-top: 1.25rem;">
                <a href="login.php">Back to login</a>
                <?php if ($hasEmail): ?>
                &nbsp;·&nbsp; <a href="forgot-password.php?cancel=1">Start over</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="js/script.js"></script>
    <?php if ($showResetStep): ?>
    <script>
        (function() {
            var inp = document.querySelector('input[name="step"][value="reset"]');
            var form = inp ? inp.closest('form') : null;
            if (!form) return;
            form.addEventListener('submit', function(e) {
                var p = document.getElementById('password').value;
                var c = document.getElementById('confirm_password').value;
                if (p !== c) { e.preventDefault(); alert('Passwords do not match.'); return false; }
                if (p.length < 6) { e.preventDefault(); alert('Password must be at least 6 characters.'); return false; }
            });
        })();
    </script>
    <?php endif; ?>
</body>
</html>
