
<?php
require_once __DIR__ . '/config.php';

if (isAdminLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

$_SESSION['admin_login_csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (!is_string($_POST['csrf_token'] ?? null) || !hash_equals($_SESSION['admin_login_csrf'], $_POST['csrf_token']))) {
    http_response_code(403); $error = 'Invalid request. Reload and try again.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = is_string($_POST['username'] ?? null)
        ? trim($_POST['username'])
        : '';

    $password = is_string($_POST['password'] ?? null)
        ? $_POST['password']
        : '';

    if ($username === '' || $password === '') {
        $error = 'Please enter username and password.';
    } else {
        try {
            $pdo = getDBConnection();

            $stmt = $pdo->prepare(
                "SELECT id_admin, username, password
                 FROM admins
                 WHERE username = ?"
            );

            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify(
                $password,
                (string) $admin['password']
            )) {

                // Prevent session fixation attacks.
                session_regenerate_id(true);

                // Establish authenticated administrator session.
                $_SESSION['admin_id'] = $admin['id_admin'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_logged_in'] = true;

                $success = 'Login successful! Redirecting...';

                header("Refresh: 2; url=dashboard.php");

            } else {
                $error = 'Invalid username or password.';
            }

        } catch (PDOException $e) {

            // Avoid exposing database error details.
            error_log("SecuraAI: Administrator login failed.");

            $error = 'An error occurred. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SecuraAI</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <i class="fas fa-shield-alt"></i>
                <span>SecuraAI - Admin</span>
            </div>

            <ul class="nav-menu">
                <li>
                    <a href="../index.php">
                        <i class="fas fa-home"></i> Site
                    </a>
                </li>
            </ul>

            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <section class="form-container" id="login-form">
        <div class="form-wrapper" style="max-width: 520px;">

            <h2 class="form-title">Admin Login</h2>

            <p class="form-subtitle">
                Sign in to access the admin panel
            </p>

            <div class="alert alert-success" style="text-align: left; font-size: 0.9rem; line-height: 1.55; margin-bottom: 1.25rem;">

                <strong>
                    <i class="fas fa-th-large"></i>
                    After sign-in you can:
                </strong>

                <ul style="margin: 0.5rem 0 0 1.1rem; padding: 0;">
                    <li>
                        <strong>Dashboard</strong> — overview and quick stats
                    </li>

                    <li>
                        <strong>Users</strong> — pending registrations, approve/reject, edit accounts
                    </li>

                    <li>
                        <strong>Messages</strong> — contact form submissions from the website
                    </li>
                </ul>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars(
                        $success,
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars(
                        $error,
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['admin_login_csrf'], ENT_QUOTES, 'UTF-8'); ?>">

                <div class="form-group">

                    <label for="username">
                        <i class="fas fa-user"></i>
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Admin username"
                        autocomplete="username"
                        required
                        value="<?php echo htmlspecialchars(
                            $username ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                    >

                </div>

                <div class="form-group">

                    <label for="password">
                        <i class="fas fa-lock"></i>
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Password"
                        autocomplete="current-password"
                        required
                    >

                </div>

                <button
                    type="submit"
                    class="btn btn-primary"
                    style="width: 100%;"
                >
                    <i class="fas fa-sign-in-alt"></i>
                    Login
                </button>

            </form>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2026 SecuraAI. Admin Panel.</p>
            </div>
        </div>
    </footer>

    <script src="../js/script.js"></script>
</body>
</html>
