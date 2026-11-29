
<?php
require_once __DIR__ . '/config.php';
requireAdmin();

$pdo = getDBConnection();

$message = '';
$error = '';
$contacts = [];

// Generate CSRF token.
if (empty($_SESSION['admin_messages_csrf_token'])) {
    $_SESSION['admin_messages_csrf_token'] =
        bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['admin_messages_csrf_token'];

// Process administrator actions.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = is_string($_POST['csrf_token'] ?? null)
        ? $_POST['csrf_token']
        : '';

    $action = is_string($_POST['action'] ?? null)
        ? $_POST['action']
        : '';

    $id = is_string($_POST['contact_id'] ?? null)
        ? filter_var(
            $_POST['contact_id'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        )
        : false;

    // Validate CSRF token.
    if (!hash_equals($csrfToken, $submittedToken)) {

        $error = 'Invalid request. Please refresh the page and try again.';

    } elseif ($action !== 'delete') {

        $error = 'Invalid action.';

    } elseif ($id === false) {

        $error = 'Invalid message ID.';

    } else {

        try {

            $stmt = $pdo->prepare(
                'DELETE FROM contacts WHERE id = ?'
            );

            $stmt->execute([$id]);

            if ($stmt->rowCount() > 0) {

                $_SESSION['admin_messages_success'] =
                    'Message deleted successfully.';

                // Generate a new CSRF token.
                $_SESSION['admin_messages_csrf_token'] =
                    bin2hex(random_bytes(32));

                // Prevent duplicate deletion on refresh.
                header('Location: messages.php', true, 303);
                exit;

            } else {

                $error = 'Message not found.';

            }

        } catch (PDOException $e) {

            error_log(
                'SecuraAI: Admin message deletion failed.'
            );

            $error = 'An error occurred while deleting the message. Please try again.';
        }
    }
}

// Display success message after redirect.
if (!empty($_SESSION['admin_messages_success'])) {

    $message = $_SESSION['admin_messages_success'];

    unset($_SESSION['admin_messages_success']);
}

// Load contact messages.
try {

    $contacts = $pdo->query(
        'SELECT id, name, email, subject, message, created_at
         FROM contacts
         ORDER BY created_at DESC'
    )->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log('SecuraAI: Failed to load contact messages.');

    $contacts = [];

    if ($error === '') {
        $error = 'Could not load messages. Please try again later.';
    }
}

$currentPage = 'messages';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Contact Messages - Admin - SecuraAI</title>

    <link rel="stylesheet" href="../css/style.css">

    <link rel="stylesheet" href="../css/dashboard.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

    <!-- Navigation -->
    <?php include __DIR__ . '/includes/nav.php'; ?>

    <div class="dashboard">

        <div class="dashboard-header">

            <div class="container">

                <h1 class="dashboard-title">
                    Contact Messages
                </h1>

                <p class="hero-subtitle">

                    Inbox from the public

                    <a href="../contact.php"
                       style="color: var(--primary-color);">

                        Contact

                    </a>

                    form

                </p>

            </div>

        </div>

        <div class="container">

            <!-- Success Message -->

            <?php if ($message): ?>

                <div class="alert alert-success">

                    <?php echo htmlspecialchars(
                        $message,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    ); ?>

                </div>

            <?php endif; ?>

            <!-- Error Message -->

            <?php if ($error): ?>

                <div class="alert alert-error">

                    <?php echo htmlspecialchars(
                        $error,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    ); ?>

                </div>

            <?php endif; ?>

            <div class="card">

                <div class="card-header"
                     style="display: flex;
                            justify-content: space-between;
                            align-items: center;
                            flex-wrap: wrap;
                            gap: 1rem;">

                    <h2 class="card-title">

                        <i class="fas fa-inbox"></i>

                        Messages
                        (<?php echo count($contacts); ?>)

                    </h2>

                    <div style="display: flex;
                                flex-wrap: wrap;
                                gap: 0.5rem;">

                        <a href="dashboard.php"
                           class="btn btn-secondary btn-sm">

                            <i class="fas fa-tachometer-alt"></i>

                            Dashboard

                        </a>

                        <a href="users.php"
                           class="btn btn-secondary btn-sm">

                            <i class="fas fa-users"></i>

                            Users

                        </a>

                    </div>

                </div>

                <div class="table-container">

                    <table class="data-table">

                        <thead>

                            <tr>

                                <th>ID</th>
                                <th>Date</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Preview</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($contacts as $c): ?>

                                <?php

                                $preview = (string) $c['message'];

                                // Preserve UTF-8 characters when possible.
                                if (function_exists('mb_strlen')) {

                                    if (mb_strlen($preview, 'UTF-8') > 80) {

                                        $preview =
                                            mb_substr(
                                                $preview,
                                                0,
                                                77,
                                                'UTF-8'
                                            ) . '...';
                                    }

                                } elseif (strlen($preview) > 80) {

                                    $preview =
                                        substr($preview, 0, 77) . '...';

                                }

                                $cid = (int) $c['id'];

                                $validEmail = filter_var(
                                    $c['email'],
                                    FILTER_VALIDATE_EMAIL
                                );

                                // Generate safe JSON for the message modal.
                                $payload = json_encode(
                                    [
                                        'name' => $c['name'],
                                        'email' => $c['email'],
                                        'subject' => $c['subject'],
                                        'message' => $c['message'],
                                        'created_at' => $c['created_at'],
                                        'valid_email' => (bool) $validEmail
                                    ],
                                    JSON_HEX_TAG |
                                    JSON_HEX_APOS |
                                    JSON_HEX_AMP |
                                    JSON_HEX_QUOT |
                                    JSON_UNESCAPED_UNICODE |
                                    JSON_INVALID_UTF8_SUBSTITUTE
                                );

                                ?>

                                <tr>

                                    <!-- Message ID -->

                                    <td>
                                        <?php echo $cid; ?>
                                    </td>

                                    <!-- Date -->

                                    <td>

                                        <?php echo htmlspecialchars(
                                            $c['created_at'],
                                            ENT_QUOTES | ENT_SUBSTITUTE,
                                            'UTF-8'
                                        ); ?>

                                    </td>

                                    <!-- Name -->

                                    <td>

                                        <?php echo htmlspecialchars(
                                            $c['name'],
                                            ENT_QUOTES | ENT_SUBSTITUTE,
                                            'UTF-8'
                                        ); ?>

                                    </td>

                                    <!-- Email -->

                                    <td>

                                        <?php if ($validEmail): ?>

                                            <a href="mailto:<?php echo htmlspecialchars(
                                                rawurlencode($c['email']),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>"
                                               style="color: var(--primary-color);">

                                                <?php echo htmlspecialchars(
                                                    $c['email'],
                                                    ENT_QUOTES | ENT_SUBSTITUTE,
                                                    'UTF-8'
                                                ); ?>

                                            </a>

                                        <?php else: ?>

                                            <?php echo htmlspecialchars(
                                                $c['email'],
                                                ENT_QUOTES | ENT_SUBSTITUTE,
                                                'UTF-8'
                                            ); ?>

                                        <?php endif; ?>

                                    </td>

                                    <!-- Subject -->

                                    <td>

                                        <?php echo htmlspecialchars(
                                            $c['subject'],
                                            ENT_QUOTES | ENT_SUBSTITUTE,
                                            'UTF-8'
                                        ); ?>

                                    </td>

                                    <!-- Message Preview -->

                                    <td style="max-width: 220px;
                                               font-size: 0.875rem;
                                               color: var(--text-muted);">

                                        <?php echo htmlspecialchars(
                                            $preview,
                                            ENT_QUOTES | ENT_SUBSTITUTE,
                                            'UTF-8'
                                        ); ?>

                                    </td>

                                    <!-- Actions -->

                                    <td>

                                        <textarea
                                            id="contact-json-<?php echo $cid; ?>"
                                            readonly
                                            class="contact-json-payload"
                                            style="position:absolute;
                                                   width:1px;
                                                   height:1px;
                                                   padding:0;
                                                   margin:-1px;
                                                   overflow:hidden;
                                                   clip:rect(0,0,0,0);
                                                   border:0;"
                                            aria-hidden="true"
                                            tabindex="-1"><?php echo htmlspecialchars(
                                                $payload !== false ? $payload : '{}',
                                                ENT_QUOTES | ENT_SUBSTITUTE,
                                                'UTF-8'
                                            ); ?></textarea>

                                        <!-- View Message -->

                                        <button
                                            type="button"
                                            class="btn btn-secondary btn-sm msg-view-btn"
                                            data-contact-id="<?php echo $cid; ?>">

                                            <i class="fas fa-eye"></i>

                                            View

                                        </button>

                                        <!-- Delete Message -->

                                        <form
                                            method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Delete this message permanently?');">

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?php echo htmlspecialchars(
                                                    $csrfToken,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ); ?>">

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="delete">

                                            <input
                                                type="hidden"
                                                name="contact_id"
                                                value="<?php echo $cid; ?>">

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                                title="Delete message">

                                                <i class="fas fa-trash"></i>

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            <?php if (empty($contacts) && !$error): ?>

                                <tr>

                                    <td colspan="7"
                                        style="text-align:center;">

                                        No messages yet.

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <!-- Message Modal -->

    <div id="msgModal"
         class="modal"
         style="display:none;
                position:fixed;
                inset:0;
                background: rgba(0,0,0,0.75);
                z-index:9999;
                align-items:center;
                justify-content:center;">

        <div class="card"
             style="max-width: 560px;
                    width: 92%;
                    margin: 1rem;
                    max-height: 90vh;
                    overflow: auto;">

            <div class="card-header"
                 style="display:flex;
                        justify-content:space-between;
                        align-items:center;">

                <h2 class="card-title">

                    <i class="fas fa-envelope-open"></i>

                    Message

                </h2>

                <button
                    type="button"
                    id="closeMsgModal"
                    class="btn btn-secondary btn-sm">

                    &times;

                </button>

            </div>

            <div style="padding: 0 1rem 1rem;">

                <p style="margin: 0.35rem 0;">

                    <strong>From:</strong>

                    <span id="msgModalName"></span>

                </p>

                <p style="margin: 0.35rem 0;">

                    <strong>Email:</strong>

                    <a id="msgModalEmailLink" href="#">

                        <span id="msgModalEmail"></span>

                    </a>

                </p>

                <p style="margin: 0.35rem 0;">

                    <strong>Subject:</strong>

                    <span id="msgModalSubject"></span>

                </p>

                <p style="margin: 0.35rem 0;">

                    <strong>Date:</strong>

                    <span id="msgModalDate"></span>

                </p>

                <hr style="border-color: var(--border-color);
                           margin: 1rem 0;">

                <p id="msgModalBody"
                   style="margin: 0;
                          white-space: pre-wrap;
                          line-height: 1.6;
                          color: var(--text-secondary);">

                </p>

            </div>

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
                document.getElementById('msgModal');

            if (!modal) return;

            function close() {

                modal.style.display = 'none';

            }

            document.getElementById('closeMsgModal')
                .addEventListener('click', close);

            modal.addEventListener('click', function(e) {

                if (e.target === modal) {

                    close();

                }

            });

            document.querySelectorAll('.msg-view-btn')
                .forEach(function(btn) {

                    btn.addEventListener('click', function() {

                        var id =
                            this.getAttribute('data-contact-id');

                        var payloadEl =
                            document.getElementById(
                                'contact-json-' + id
                            );

                        if (!payloadEl) return;

                        var data;

                        try {

                            data = JSON.parse(payloadEl.value);

                            if (
                                !data ||
                                typeof data !== 'object' ||
                                typeof data.message !== 'string'
                            ) {
                                throw new Error('Invalid message data.');
                            }

                        } catch (e) {

                            alert('Could not read message data.');

                            return;

                        }

                        // Safely display message contents.
                        document.getElementById('msgModalName')
                            .textContent = data.name || '';

                        var em = data.email || '';

                        document.getElementById('msgModalEmail')
                            .textContent = em;

                        var link =
                            document.getElementById('msgModalEmailLink');

                        if (
                            data.valid_email === true &&
                            typeof em === 'string' &&
                            em !== ''
                        ) {

                            link.href =
                                'mailto:' + encodeURIComponent(em);

                        } else {

                            link.removeAttribute('href');

                        }

                        document.getElementById('msgModalSubject')
                            .textContent = data.subject || '';

                        document.getElementById('msgModalDate')
                            .textContent = data.created_at || '';

                        document.getElementById('msgModalBody')
                            .textContent = data.message || '';

                        modal.style.display = 'flex';

                    });

                });

        })();

    </script>

</body>

</html>
