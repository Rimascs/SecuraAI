
<?php
session_start();

// Redirect if already logged in.
if (!empty($_SESSION['logged_in'])) {
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/config/database.php';

$error = '';
$success = '';
$errors = [];
$username = '';
$email = '';
$termsAccepted = false;

// Generate CSRF token.
if (empty($_SESSION['register_csrf_token'])) {
    $_SESSION['register_csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate input types.
    $username = is_string($_POST['username'] ?? null)
        ? trim($_POST['username'])
        : '';

    $email = is_string($_POST['email'] ?? null)
        ? trim($_POST['email'])
        : '';

    $password = is_string($_POST['password'] ?? null)
        ? $_POST['password']
        : '';

    $confirmPassword = is_string($_POST['confirm_password'] ?? null)
        ? $_POST['confirm_password']
        : '';

    $termsAccepted = ($_POST['terms'] ?? '') === 'on';

    $csrfToken = is_string($_POST['csrf_token'] ?? null)
        ? $_POST['csrf_token']
        : '';

    // CSRF protection.
    if (!hash_equals($_SESSION['register_csrf_token'], $csrfToken)) {
        $errors['csrf'] = 'Invalid request. Please refresh the page and try again.';
    }

    // Username validation.
    if ($username === '') {
        $errors['username'] = 'Username is required.';
    } elseif (!preg_match('/^[A-Za-z]+$/D', $username)) {
        $errors['username'] = 'Username must contain letters only (A-Z).';
    } elseif (strlen($username) < 4) {
        $errors['username'] = 'Username must be at least 4 characters long.';
    } elseif (strlen($username) > 50) {
        $errors['username'] = 'Username must not exceed 50 characters.';
    }

    // Email validation.
    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (preg_match('/^[0-9]/', $email)) {
        $errors['email'] = 'Email cannot start with a number.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    } elseif (strlen($email) > 100) {
        $errors['email'] = 'Email must not exceed 100 characters.';
    }

    // Password validation.
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    } elseif (strlen($password) > 72) {
        $errors['password'] = 'Password must not exceed 72 bytes.';
    } elseif (strpos($password, "\0") !== false) {
        $errors['password'] = 'Password contains invalid characters.';
    }

    // Confirm password validation.
    if ($confirmPassword === '') {
        $errors['confirm_password'] = 'Confirm password is required.';
    } elseif ($password !== $confirmPassword) {
        $errors['confirm_password'] = 'Passwords do not match. Please try again.';
    }

    // Validate terms acceptance on the server.
    if (!$termsAccepted) {
        $errors['terms'] = 'You must agree to the Terms and Conditions.';
    }

    // Check username and email uniqueness.
    if (empty($errors)) {
        try {
            $pdo = getDBConnection();

            $stmt = $pdo->prepare(
                "SELECT id FROM users WHERE username = ?"
            );

            $stmt->execute([$username]);

            if ($stmt->fetch()) {
                $errors['username'] = 'Username already exists. Please try again.';
            }

            $stmt = $pdo->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $errors['email'] = 'Email already exists. Please try again.';
            }

            if (empty($errors)) {

                // Secure password hashing.
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $pdo->prepare(
                    "INSERT INTO users
                    (username, email, password, status)
                    VALUES (?, ?, ?, 'pending')"
                );

                $stmt->execute([
                    $username,
                    $email,
                    $hashedPassword
                ]);

                $success = 'Registration submitted successfully! Please wait for Admin approval before you can log in.';

                // Generate a new token after successful registration.
                $_SESSION['register_csrf_token'] =
                    bin2hex(random_bytes(32));
            }

        } catch (PDOException $e) {

            // Avoid exposing database errors.
            error_log('SecuraAI: User registration failed.');

            $error = 'An error occurred. Please try again later.';
        }
    }

    // Preserve database error messages.
    if (!empty($errors)) {
        $error = implode(' ', array_values($errors));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - SecuraAI</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- Navigation -->
    <?php
    $currentPage = 'register';
    include __DIR__ . '/includes/nav.php';
    ?>

    <!-- Registration Form -->
    <section class="form-container" id="register-form">

        <div class="form-wrapper" style="max-width: 520px;">

            <h2 class="form-title">Create Account</h2>

            <p class="form-subtitle">
                Join us to protect your network
            </p>

            <?php if ($success): ?>

                <div class="alert alert-success" style="text-align:center; padding: 1.5rem; font-size: 1.05rem; line-height: 1.7; border: 1px solid var(--success-color); border-radius: 12px;">

                    <i class="fas fa-clock" style="font-size: 2rem; display: block; margin-bottom: 0.5rem; color: var(--warning-color);"></i>

                    <?php
                    echo htmlspecialchars(
                        $success,
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>

                    <br>

                    <a href="login.php" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">
                        <i class="fas fa-sign-in-alt"></i>
                        Go to Login Page
                    </a>

                </div>

            <?php else: ?>

                <?php if ($error): ?>

                    <div class="alert alert-error">
                        <?php
                        echo htmlspecialchars(
                            $error,
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                    </div>

                <?php endif; ?>

                <form id="registerForm" method="POST" action="register.php">

                    <!-- CSRF Protection -->
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php echo htmlspecialchars($_SESSION['register_csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
                    >

                    <!-- Username -->
                    <div class="form-group">

                        <label for="username">
                            <i class="fas fa-user"></i>
                            Username
                        </label>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Enter your username"
                            autocomplete="username"
                            maxlength="50"
                            required
                            value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>"
                            <?php if (isset($errors['username'])): ?>
                                class="input-error"
                            <?php endif; ?>
                        >

                        <?php if (isset($errors['username'])): ?>

                            <span class="field-error">
                                <?php echo htmlspecialchars($errors['username'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>

                        <?php endif; ?>

                    </div>

                    <!-- Email -->
                    <div class="form-group">

                        <label for="email">
                            <i class="fas fa-envelope"></i>
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            autocomplete="email"
                            maxlength="100"
                            required
                            value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                            <?php if (isset($errors['email'])): ?>
                                class="input-error"
                            <?php endif; ?>
                        >

                        <?php if (isset($errors['email'])): ?>

                            <span class="field-error">
                                <?php echo htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>

                        <?php endif; ?>

                    </div>

                    <!-- Password -->
                    <div class="form-group">

                        <label for="password">
                            <i class="fas fa-lock"></i>
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Create a password (min 6 characters)"
                            autocomplete="new-password"
                            required
                            minlength="6"
                            maxlength="72"
                            <?php if (isset($errors['password'])): ?>
                                class="input-error"
                            <?php endif; ?>
                        >

                        <?php if (isset($errors['password'])): ?>

                            <span class="field-error">
                                <?php echo htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>

                        <?php endif; ?>

                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">

                        <label for="confirmPassword">
                            <i class="fas fa-lock"></i>
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            id="confirmPassword"
                            name="confirm_password"
                            placeholder="Confirm your password"
                            autocomplete="new-password"
                            maxlength="72"
                            required
                            <?php if (isset($errors['confirm_password'])): ?>
                                class="input-error"
                            <?php endif; ?>
                        >

                        <?php if (isset($errors['confirm_password'])): ?>

                            <span class="field-error">
                                <?php echo htmlspecialchars($errors['confirm_password'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>

                        <?php endif; ?>

                    </div>

                    <!-- Terms and Conditions -->
                    <div class="form-group">

                        <label>

                            <input
                                type="checkbox"
                                style="width: 10%;"
                                id="terms"
                                name="terms"
                                required
                                <?php if ($termsAccepted): ?>
                                    checked
                                <?php endif; ?>
                            >

                            I agree to the

                            <a href="terms.php" target="_blank" rel="noopener noreferrer" style="color: var(--primary-color);">
                                Terms and Conditions
                            </a>

                        </label>

                        <?php if (isset($errors['terms'])): ?>

                            <span class="field-error">
                                <?php echo htmlspecialchars($errors['terms'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>

                        <?php endif; ?>

                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">

                        <i class="fas fa-user-plus"></i>
                        Create Account

                    </button>

                    <div class="form-footer">

                        Already have an account?
                        <a href="login.php">Login here</a>

                    </div>

                </form>

            <?php endif; ?>

        </div>

    </section>

    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="js/script.js"></script>

    <script>
        var regForm = document.getElementById('registerForm');

        if (regForm) {

            regForm.addEventListener('submit', function(e) {

                var password =
                    document.getElementById('password').value;

                var confirmPassword =
                    document.getElementById('confirmPassword').value;

                if (password !== confirmPassword) {

                    e.preventDefault();

                    alert('Passwords do not match. Please try again.');

                    return false;
                }

                if (password.length < 6) {

                    e.preventDefault();

                    alert('Password must be at least 6 characters.');

                    return false;
                }
            });
        }
    </script>

</body>
</html>
