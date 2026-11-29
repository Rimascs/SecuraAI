
<?php
session_start();
require_once __DIR__ . '/config/database.php';

$error = '';
$success = '';
$email = '';

if (isset($_GET['reset']) && $_GET['reset'] === '1') {
    $success = 'Your password has been reset. You can log in with your new password.';
}

$_SESSION['user_login_csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (!is_string($_POST['csrf_token'] ?? null) || !hash_equals($_SESSION['user_login_csrf'], $_POST['csrf_token']))) {
    http_response_code(403); $error = 'Invalid request. Reload and try again.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = is_string($_POST['email'] ?? null)
        ? trim($_POST['email'])
        : '';

    $password = is_string($_POST['password'] ?? null)
        ? $_POST['password']
        : '';

    if ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } else {
        try {
            $pdo = getDBConnection();

            $stmt = $pdo->prepare(
                "SELECT id, username, email, password, full_name, status, note
                 FROM users WHERE email = ?"
            );

            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {

                if ($user['status'] === 'pending') {

                    $error = 'Your request is under review. Please wait for Admin approval to log in.';

                } elseif ($user['status'] === 'rejected') {

                    $reason = trim($user['note'] ?? '');

                    if ($reason !== '') {
                        $error = 'Your registration has been rejected by the Admin for the following reason: ' . $reason;
                    } else {
                        $error = 'Your registration has been rejected by the Admin. Please contact support for more information.';
                    }

                } elseif ($user['status'] === 'approved') {

                    // Prevent session fixation.
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['full_name'] = $user['full_name'] ?? $user['username'];
                    $_SESSION['logged_in'] = true;
                    $_SESSION['user_auth_fingerprint'] = hash('sha256', $user['password']);

                    $success = 'Login successful! Redirecting...';

                    header("Refresh: 2; url=dashboard.php");

                } else {
                    $error = 'Your account is not authorized to log in.';
                }

            } else {
                $error = 'Login failed. Invalid email or password.';
            }

        } catch (PDOException $e) {

            // Log the error without exposing database details.
            error_log('SecuraAI: User login failed.');

            $error = 'An error occurred. Please try again later.';
        }
    }
}

// Redirect if already logged in.
require_once __DIR__ . '/includes/user_session.php';
if (current_user_session()) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SecuraAI</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- Navigation -->
    <?php $currentPage = 'login'; include __DIR__ . '/includes/nav.php'; ?>

    <!-- Login Form -->
    <section class="form-container" id="login-form">
        <div class="form-wrapper" style="max-width: 520px;">

            <h2 class="form-title">Welcome Back</h2>

            <p class="form-subtitle">
                Sign in to access your dashboard
            </p>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form id="loginForm" method="POST" action="login.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['user_login_csrf'], ENT_QUOTES, 'UTF-8'); ?>">

                <div class="form-group">

                    <label for="email">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        autocomplete="username"
                        required
                        value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                    >

                </div>

                <div class="form-group">

                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                </div>

                <div class="form-group" style="display:flex; justify-content:space-between; align-items:center;">

                    <label style="margin:0;">
                        <input
                            style="width: 10%;"
                            type="checkbox"
                            id="remember"
                            name="remember"
                        >
                        Remember me
                    </label>

                    <a href="forgot-password.php" style="color:var(--primary-color); text-decoration:none;">
                        Forgot password?
                    </a>

                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-sign-in-alt"></i>
                    Login
                </button>

                <div class="form-footer">
                    Don't have an account?
                    <a href="register.php">Sign up here</a>
                </div>

            </form>
        </div>
    </section>

    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="js/script.js"></script>

</body>
</html>
