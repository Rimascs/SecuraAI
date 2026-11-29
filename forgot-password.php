<?php
/**
 * Simplified forgot password (demo): fixed verification code, no real email.
 */
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/config/database.php';

/** Demo / simplified verification code (not sent by email in this build) */
const FP_DEMO_VERIFICATION_CODE = '123456';

$error = '';
$info = '';

if (isset($_GET['cancel'])) {
    unset($_SESSION['fp_email'], $_SESSION['fp_user_id'], $_SESSION['fp_verified'], $_SESSION['fp_flash_info']);
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $step = $_POST['step'] ?? '';
    try {
        $pdo = getDBConnection();

        if ($step === 'email') {
            $email = trim($_POST['email'] ?? '');
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } else {
                $stmt = $pdo->prepare('SELECT id, email FROM users WHERE email = ?');
                $stmt->execute([$email]);
                $row = $stmt->fetch();
                if (!$row) {
                    $error = 'No account found with this email address.';
                } else {
                    $_SESSION['fp_email'] = $row['email'];
                    $_SESSION['fp_user_id'] = (int) $row['id'];
                    unset($_SESSION['fp_verified']);
                    $_SESSION['fp_flash_info'] = 'A verification code has been sent to your email. Please enter it below to continue.';
                    header('Location: forgot-password.php');
                    exit;
                }
            }
        } elseif ($step === 'code') {
            if (empty($_SESSION['fp_email']) || empty($_SESSION['fp_user_id'])) {
                $error = 'Please enter your email first.';
            } else {
                $code = trim($_POST['code'] ?? '');
                if ($code === FP_DEMO_VERIFICATION_CODE) {
                    $_SESSION['fp_verified'] = true;
                    header('Location: forgot-password.php');
                    exit;
                }
                $error = 'Invalid verification code. Please try again.';
            }
        } elseif ($step === 'reset') {
            if (empty($_SESSION['fp_verified']) || empty($_SESSION['fp_user_id'])) {
                $error = 'Please verify your code first.';
            } else {
                $password = $_POST['password'] ?? '';
                $confirm = $_POST['confirm_password'] ?? '';
                if (strlen($password) < 6) {
                    $error = 'Password must be at least 6 characters.';
                } elseif ($password !== $confirm) {
                    $error = 'Passwords do not match.';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
                    $stmt->execute([$hash, $_SESSION['fp_user_id']]);
                    unset($_SESSION['fp_email'], $_SESSION['fp_user_id'], $_SESSION['fp_verified'], $_SESSION['fp_flash_info']);
                    header('Location: login.php?reset=1');
                    exit;
                }
            }
        }
    } catch (PDOException $e) {
        $error = 'An error occurred. Please try again later.';
    }
}

$hasEmail = !empty($_SESSION['fp_email']) && !empty($_SESSION['fp_user_id']);
$verified = !empty($_SESSION['fp_verified']);
$showCodeStep = $hasEmail && !$verified;
$showResetStep = $hasEmail && $verified;

if (!empty($_SESSION['fp_flash_info'])) {
    $info = $_SESSION['fp_flash_info'];
    unset($_SESSION['fp_flash_info']);
}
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
                <input type="hidden" name="step" value="reset">
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> New password</label>
                    <input type="password" id="password" name="password" required minlength="6" placeholder="At least 6 characters" autocomplete="new-password">
                </div>
                <div class="form-group">
                    <label for="confirm_password"><i class="fas fa-lock"></i> Confirm new password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6" placeholder="Confirm password" autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-save"></i> Save new password
                </button>
            </form>
            <?php elseif ($showCodeStep): ?>
           
            <form method="POST" action="forgot-password.php">
                <input type="hidden" name="step" value="code">
                <div class="form-group">
                    <label for="code"><i class="fas fa-key"></i> Verification code</label>
                    <input type="text" id="code" name="code" required placeholder="Enter code" autocomplete="one-time-code" inputmode="numeric">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-check"></i> Verify code
                </button>
            </form>
            <?php else: ?>
            <form method="POST" action="forgot-password.php">
                <input type="hidden" name="step" value="email">
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your account email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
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
