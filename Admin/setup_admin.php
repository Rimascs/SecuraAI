
<?php
/**
 * SecuraAI - Administrator Setup
 *
 * Run this script from the command line only.
 * Creates the first administrator account.
 * No hardcoded administrator credentials.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Access denied.');
}

require_once dirname(__DIR__) . '/config/database.php';

try {
    $pdo = getDBConnection();

    $stmt = $pdo->query("SELECT COUNT(*) FROM admins");
    $count = (int) $stmt->fetchColumn();

    if ($count > 0) {
        exit("An administrator account already exists.\n");
    }

    echo "SecuraAI - Administrator Setup\n";
    echo "--------------------------------\n";

    echo "Enter administrator username: ";
    $username = trim((string) fgets(STDIN));

    echo "Enter administrator email: ";
    $email = trim((string) fgets(STDIN));

    if (
        strlen($username) < 3 ||
        strlen($username) > 45 ||
        !preg_match('/^[a-zA-Z0-9_.-]+$/', $username)
    ) {
        exit("Invalid administrator username.\n");
    }

    if (
        strlen($email) > 45 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        exit("Invalid email address.\n");
    }

    $password = bin2hex(random_bytes(16));

    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $stmt = $pdo->prepare(
        "INSERT INTO admins (username, password, email)
         VALUES (?, ?, ?)"
    );

    $stmt->execute([
        $username,
        $passwordHash,
        $email
    ]);

    echo "\nAdministrator created successfully.\n";
    echo "Username: " . $username . "\n";
    echo "Generated password: " . $password . "\n";
    echo "Store your password securely.\n";

} catch (Throwable $e) {
    error_log("SecuraAI: Administrator setup failed.");
    exit("Administrator setup failed.\n");
}
