
<?php
require_once __DIR__ . '/config.php';
requireAdmin();

$pdo = getDBConnection();

$message = '';
$error = '';
$pendingUsers = [];
$users = [];

// Generate CSRF token.
if (empty($_SESSION['admin_users_csrf_token'])) {
    $_SESSION['admin_users_csrf_token'] =
        bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['admin_users_csrf_token'];

// Process administrator actions.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = is_string($_POST['csrf_token'] ?? null)
        ? $_POST['csrf_token']
        : '';

    $action = is_string($_POST['action'] ?? null)
        ? $_POST['action']
        : '';

    $id = is_string($_POST['user_id'] ?? null)
        ? filter_var(
            $_POST['user_id'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        )
        : false;

    $allowedActions = [
        'approve',
        'reject',
        'delete',
        'edit'
    ];

    // Validate CSRF token.
    if (!hash_equals($csrfToken, $submittedToken)) {

        $error = 'Invalid request. Please refresh the page and try again.';

    } elseif ($id === false) {

        $error = 'Invalid user ID.';

    } elseif (!in_array($action, $allowedActions, true)) {

        $error = 'Invalid action.';

    } else {

        try {

            switch ($action) {

                // Approve user.
                case 'approve':

                    $stmt = $pdo->prepare(
                        "UPDATE users
                         SET status = 'approved', note = NULL
                         WHERE id = ? AND status = 'pending'"
                    );

                    $stmt->execute([$id]);

                    if ($stmt->rowCount() > 0) {
                        $message = 'User approved successfully.';
                    } else {
                        $error = 'No pending user found.';
                    }

                    break;

                // Reject user.
                case 'reject':

                    $note = is_string($_POST['note'] ?? null)
                        ? trim($_POST['note'])
                        : '';

                    if ($note === '') {

                        $error = 'Rejection reason is required.';

                    } elseif (strlen($note) > 2000) {

                        $error = 'Rejection reason is too long.';

                    } else {

                        $stmt = $pdo->prepare(
                            "UPDATE users
                             SET status = 'rejected', note = ?
                             WHERE id = ? AND status = 'pending'"
                        );

                        $stmt->execute([$note, $id]);

                        if ($stmt->rowCount() > 0) {
                            $message = 'User rejected.';
                        } else {
                            $error = 'No pending user found.';
                        }
                    }

                    break;

                // Delete user.
                case 'delete':

                    $stmt = $pdo->prepare(
                        "DELETE FROM users WHERE id = ?"
                    );

                    $stmt->execute([$id]);

                    if ($stmt->rowCount() > 0) {
                        $message = 'User deleted successfully.';
                    } else {
                        $error = 'User not found.';
                    }

                    break;

                // Edit user.
                case 'edit':

                    $username = is_string($_POST['username'] ?? null)
                        ? trim($_POST['username'])
                        : '';

                    $email = is_string($_POST['email'] ?? null)
                        ? trim($_POST['email'])
                        : '';

                    $full_name = is_string($_POST['full_name'] ?? null)
                        ? trim($_POST['full_name'])
                        : '';

                    if ($username === '' || $email === '') {

                        $error = 'Username and email are required.';

                    } elseif (
                        !preg_match('/^[A-Za-z]+$/D', $username) ||
                        strlen($username) < 4 ||
                        strlen($username) > 50
                    ) {

                        $error = 'Username must contain 4 to 50 letters only.';

                    } elseif (
                        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                        strlen($email) > 100 ||
                        preg_match('/^[0-9]/', $email)
                    ) {

                        $error = 'Please enter a valid email address.';

                    } elseif (strlen($full_name) > 100) {

                        $error = 'Full name is too long.';

                    } else {

                        // Check that the user exists.
                        $stmt = $pdo->prepare(
                            "SELECT id FROM users WHERE id = ?"
                        );

                        $stmt->execute([$id]);

                        if (!$stmt->fetch()) {

                            $error = 'User not found.';

                        } else {

                            // Check username uniqueness.
                            $stmt = $pdo->prepare(
                                "SELECT id FROM users
                                 WHERE username = ? AND id != ?"
                            );

                            $stmt->execute([$username, $id]);

                            if ($stmt->fetch()) {

                                $error = 'Username already exists.';

                            } else {

                                // Check email uniqueness.
                                $stmt = $pdo->prepare(
                                    "SELECT id FROM users
                                     WHERE email = ? AND id != ?"
                                );

                                $stmt->execute([$email, $id]);

                                if ($stmt->fetch()) {

                                    $error = 'Email already exists.';

                                } else {

                                    $stmt = $pdo->prepare(
                                        "UPDATE users
                                         SET username = ?,
                                             email = ?,
                                             full_name = ?
                                         WHERE id = ?"
                                    );

                                    $stmt->execute([
                                        $username,
                                        $email,
                                        $full_name,
                                        $id
                                    ]);

                                    $message = 'User updated successfully.';
                                }
                            }
                        }
                    }

                    break;
            }

        } catch (PDOException $e) {

            error_log('SecuraAI: Admin user management action failed.');

            $error = 'An error occurred while processing the request. Please try again.';
        }
    }

    // Prevent duplicate actions on page refresh.
    if ($message !== '') {

        $_SESSION['admin_users_success'] = $message;

        $_SESSION['admin_users_csrf_token'] =
            bin2hex(random_bytes(32));

        header('Location: users.php', true, 303);
        exit;
    }
}

// Display success message after redirect.
if (!empty($_SESSION['admin_users_success'])) {

    $message = $_SESSION['admin_users_success'];

    unset($_SESSION['admin_users_success']);
}

// Load users.
try {

    $pendingUsers = $pdo->query(
        "SELECT id, username, email, full_name, created_at
         FROM users
         WHERE status = 'pending'
         ORDER BY created_at DESC"
    )->fetchAll(PDO::FETCH_ASSOC);

    $users = $pdo->query(
        "SELECT id, username, email, full_name, created_at, status
         FROM users
         ORDER BY id ASC"
    )->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log('SecuraAI: Failed to load users.');

    $error = 'Could not load user information.';
}

$currentPage = 'users';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Users - Admin - SecuraAI</title>

    <link rel="stylesheet" href="../css/style.css">

    <link rel="stylesheet" href="../css/dashboard.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

    <?php include __DIR__ . '/includes/nav.php'; ?>

    <div class="dashboard">

        <div class="dashboard-header">

            <div class="container">

                <h1 class="dashboard-title">
                    Manage Users
                </h1>

                <p class="hero-subtitle">
                    View, edit and delete registered users
                </p>

                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1rem;">

                    <a href="dashboard.php" class="btn btn-secondary btn-sm">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>

                    <a href="messages.php" class="btn btn-secondary btn-sm">
                        <i class="fas fa-inbox"></i>
                        Messages
                    </a>

                </div>

            </div>

        </div>

        <div class="container">

            <?php if ($message): ?>

                <div class="alert alert-success">
                    <?php echo htmlspecialchars(
                        $message,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    ); ?>
                </div>

            <?php endif; ?>

            <?php if ($error): ?>

                <div class="alert alert-error">
                    <?php echo htmlspecialchars(
                        $error,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    ); ?>
                </div>

            <?php endif; ?>

            <!-- Pending Registrations -->

            <?php if (!empty($pendingUsers)): ?>

                <div class="card" style="margin-bottom: 2rem; border: 1px solid var(--warning-color);">

                    <div class="card-header" style="background: rgba(255, 170, 0, 0.1);">

                        <h2 class="card-title" style="color: var(--warning-color);">

                            <i class="fas fa-user-clock"></i>

                            Pending Registrations
                            (<?php echo count($pendingUsers); ?>)

                        </h2>

                    </div>

                    <div class="table-container">

                        <table class="data-table">

                            <thead>

                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Full Name</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($pendingUsers as $pu): ?>

                                    <tr>

                                        <td>
                                            <?php echo (int) $pu['id']; ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars(
                                                $pu['username'],
                                                ENT_QUOTES | ENT_SUBSTITUTE,
                                                'UTF-8'
                                            ); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars(
                                                $pu['email'],
                                                ENT_QUOTES | ENT_SUBSTITUTE,
                                                'UTF-8'
                                            ); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars(
                                                $pu['full_name'] ?? '-',
                                                ENT_QUOTES | ENT_SUBSTITUTE,
                                                'UTF-8'
                                            ); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars(
                                                $pu['created_at'],
                                                ENT_QUOTES | ENT_SUBSTITUTE,
                                                'UTF-8'
                                            ); ?>
                                        </td>

                                        <td style="display: flex; gap: 0.5rem; flex-wrap: wrap;">

                                            <!-- Approve -->

                                            <form method="POST" style="display:inline;">

                                                <input type="hidden"
                                                       name="csrf_token"
                                                       value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                                                <input type="hidden"
                                                       name="action"
                                                       value="approve">

                                                <input type="hidden"
                                                       name="user_id"
                                                       value="<?php echo (int) $pu['id']; ?>">

                                                <button type="submit"
                                                        class="btn btn-sm"
                                                        style="background: var(--success-color); color: #000; font-weight: 600;">

                                                    <i class="fas fa-check"></i>
                                                    Approve

                                                </button>

                                            </form>

                                            <!-- Reject -->

                                            <form method="POST"
                                                  style="display:inline;"
                                                  onsubmit="return confirm('Are you sure you want to reject this user?');">

                                                <input type="hidden"
                                                       name="csrf_token"
                                                       value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                                                <input type="hidden"
                                                       name="action"
                                                       value="reject">

                                                <input type="hidden"
                                                       name="user_id"
                                                       value="<?php echo (int) $pu['id']; ?>">

                                                <div class="form-group"
                                                     style="margin-top:0.5rem; min-width:200px;">

                                                    <textarea
                                                        name="note"
                                                        rows="2"
                                                        maxlength="2000"
                                                        required
                                                        placeholder="Rejection reason..."
                                                        style="width:100%;"></textarea>

                                                </div>

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">

                                                    <i class="fas fa-times"></i>
                                                    Reject

                                                </button>

                                            </form>

                                            <!-- Delete -->

                                            <form method="POST"
                                                  style="display:inline;"
                                                  onsubmit="return confirm('Delete this user? This cannot be undone.');">

                                                <input type="hidden"
                                                       name="csrf_token"
                                                       value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                                                <input type="hidden"
                                                       name="action"
                                                       value="delete">

                                                <input type="hidden"
                                                       name="user_id"
                                                       value="<?php echo (int) $pu['id']; ?>">

                                                <button type="submit"
                                                        class="btn btn-sm"
                                                        style="background: rgba(255,0,64,0.2); color: var(--danger-color);">

                                                    <i class="fas fa-trash"></i>
                                                    Delete

                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            <?php endif; ?>

            <!-- All Users -->

            <div class="card">

                <div class="card-header">

                    <h2 class="card-title">

                        <i class="fas fa-users"></i>

                        All Users
                        (<?php echo count($users); ?>)

                    </h2>

                </div>

                <div class="table-container">

                    <table class="data-table">

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Full Name</th>
                                <th>Status</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($users as $u): ?>

                                <tr id="row-<?php echo (int) $u['id']; ?>">

                                    <td>
                                        <?php echo (int) $u['id']; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $u['username'],
                                            ENT_QUOTES | ENT_SUBSTITUTE,
                                            'UTF-8'
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $u['email'],
                                            ENT_QUOTES | ENT_SUBSTITUTE,
                                            'UTF-8'
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $u['full_name'] ?? '-',
                                            ENT_QUOTES | ENT_SUBSTITUTE,
                                            'UTF-8'
                                        ); ?>
                                    </td>

                                    <td>

                                        <?php

                                        $statusLabels = [
                                            'pending' => 'Pending',
                                            'approved' => 'Approved',
                                            'rejected' => 'Rejected',
                                            'unknown' => 'Unknown'
                                        ];

                                        $statusColors = [
                                            'pending' => 'var(--warning-color)',
                                            'approved' => 'var(--success-color)',
                                            'rejected' => 'var(--danger-color)',
                                            'unknown' => 'var(--text-muted)'
                                        ];

                                        $statusBgs = [
                                            'pending' => 'rgba(255,170,0,0.15)',
                                            'approved' => 'rgba(0,255,136,0.15)',
                                            'rejected' => 'rgba(255,0,64,0.15)',
                                            'unknown' => 'rgba(128,128,128,0.15)'
                                        ];

                                        $st = $u['status'] ?? 'unknown';

                                        if (!isset($statusLabels[$st])) {
                                            $st = 'unknown';
                                        }

                                        ?>

                                        <span style="padding: 0.25rem 0.75rem;
                                                     border-radius: 20px;
                                                     font-size: 0.8rem;
                                                     font-weight: 600;
                                                     background: <?php echo $statusBgs[$st]; ?>;
                                                     color: <?php echo $statusColors[$st]; ?>;
                                                     border: 1px solid <?php echo $statusColors[$st]; ?>;">

                                            <?php echo $statusLabels[$st]; ?>

                                        </span>

                                    </td>

                                    <td>

                                        <?php echo htmlspecialchars(
                                            $u['created_at'],
                                            ENT_QUOTES | ENT_SUBSTITUTE,
                                            'UTF-8'
                                        ); ?>

                                    </td>

                                    <td>

                                        <div style="display: flex; gap: 0.4rem; flex-wrap: wrap;">

                                            <?php if ($st === 'pending'): ?>

                                                <!-- Approve -->

                                                <form method="POST" style="display:inline;">

                                                    <input type="hidden"
                                                           name="csrf_token"
                                                           value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                                                    <input type="hidden"
                                                           name="action"
                                                           value="approve">

                                                    <input type="hidden"
                                                           name="user_id"
                                                           value="<?php echo (int) $u['id']; ?>">

                                                    <button type="submit"
                                                            class="btn btn-sm"
                                                            style="background: var(--success-color); color: #000; font-weight: 600;"
                                                            title="Approve">

                                                        <i class="fas fa-check"></i>

                                                    </button>

                                                </form>

                                                <!-- Reject -->

                                                <form method="POST"
                                                      style="display:inline;"
                                                      onsubmit="return confirm('Are you sure you want to reject this user?');">

                                                    <input type="hidden"
                                                           name="csrf_token"
                                                           value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                                                    <input type="hidden"
                                                           name="action"
                                                           value="reject">

                                                    <input type="hidden"
                                                           name="user_id"
                                                           value="<?php echo (int) $u['id']; ?>">

                                                    <div class="form-group"
                                                         style="margin-top:0.5rem; min-width:200px;">

                                                        <textarea
                                                            name="note"
                                                            rows="2"
                                                            maxlength="2000"
                                                            required
                                                            placeholder="Rejection reason..."
                                                            style="width:100%;"></textarea>

                                                    </div>

                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm"
                                                            title="Reject">

                                                        <i class="fas fa-times"></i>

                                                    </button>

                                                </form>

                                            <?php endif; ?>

                                            <!-- Edit -->

                                            <button
                                                type="button"
                                                class="btn btn-secondary btn-sm edit-user-btn"
                                                title="Edit user"
                                                data-id="<?php echo (int) $u['id']; ?>"
                                                data-username="<?php echo htmlspecialchars($u['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                                data-email="<?php echo htmlspecialchars($u['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                                data-fullname="<?php echo htmlspecialchars($u['full_name'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">

                                                <i class="fas fa-edit"></i>

                                            </button>

                                            <!-- Delete -->

                                            <form method="POST"
                                                  style="display:inline;"
                                                  onsubmit="return confirm('Delete this user? This cannot be undone.');">

                                                <input type="hidden"
                                                       name="csrf_token"
                                                       value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                                                <input type="hidden"
                                                       name="action"
                                                       value="delete">

                                                <input type="hidden"
                                                       name="user_id"
                                                       value="<?php echo (int) $u['id']; ?>">

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        title="Delete user">

                                                    <i class="fas fa-trash"></i>

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            <?php if (empty($users)): ?>

                                <tr>

                                    <td colspan="7" style="text-align:center;">
                                        No users found.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <!-- Edit User Modal -->

    <div id="editModal"
         class="modal"
         style="display:none;
                position:fixed;
                inset:0;
                background: rgba(0,0,0,0.7);
                z-index:9999;
                align-items:center;
                justify-content:center;">

        <div class="card"
             style="max-width: 480px; width: 90%; margin: 1rem;">

            <div class="card-header"
                 style="display:flex; justify-content:space-between; align-items:center;">

                <h2 class="card-title">

                    <i class="fas fa-user-edit"></i>

                    Edit User

                </h2>

                <button type="button"
                        id="closeModal"
                        class="btn btn-secondary btn-sm">

                    &times;

                </button>

            </div>

            <form method="POST" id="editUserForm">

                <input type="hidden"
                       name="csrf_token"
                       value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                <input type="hidden"
                       name="action"
                       value="edit">

                <input type="hidden"
                       name="user_id"
                       id="edit_user_id">

                <div class="form-group">

                    <label for="edit_username">
                        Username
                    </label>

                    <input
                        type="text"
                        id="edit_username"
                        name="username"
                        minlength="4"
                        maxlength="50"
                        required>

                </div>

                <div class="form-group">

                    <label for="edit_email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="edit_email"
                        name="email"
                        maxlength="100"
                        required>

                </div>

                <div class="form-group">

                    <label for="edit_full_name">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="edit_full_name"
                        name="full_name"
                        maxlength="100">

                </div>

                <button type="submit"
                        class="btn btn-primary">

                    <i class="fas fa-save"></i>

                    Save

                </button>

                <button type="button"
                        id="cancelEdit"
                        class="btn btn-secondary">

                    Cancel

                </button>

            </form>

        </div>

    </div>

    <!-- Footer -->

    <footer class="footer">

        <div class="container">

            <div class="footer-bottom">

                <p>
                    &copy; 2026 SecuraAI. Admin Panel.
                </p>

            </div>

        </div>

    </footer>

    <script src="../js/script.js"></script>

    <script>

        (function() {

            var modal =
                document.getElementById('editModal');

            var form =
                document.getElementById('editUserForm');

            if (!modal || !form) return;

            document.querySelectorAll('.edit-user-btn')
                .forEach(function(btn) {

                    btn.addEventListener('click', function() {

                        document.getElementById('edit_user_id').value =
                            this.getAttribute('data-id');

                        document.getElementById('edit_username').value =
                            this.getAttribute('data-username') || '';

                        document.getElementById('edit_email').value =
                            this.getAttribute('data-email') || '';

                        document.getElementById('edit_full_name').value =
                            this.getAttribute('data-fullname') || '';

                        modal.style.display = 'flex';

                    });

                });

            function closeModal() {

                modal.style.display = 'none';

            }

            document.getElementById('closeModal')
                .addEventListener('click', closeModal);

            document.getElementById('cancelEdit')
                .addEventListener('click', closeModal);

            modal.addEventListener('click', function(e) {

                if (e.target === modal) {
                    closeModal();
                }

            });

        })();

    </script>

</body>

</html>
