
<?php
session_start();

// Clear administrator session data.
unset(
    $_SESSION['admin_id'],
    $_SESSION['admin_username'],
    $_SESSION['admin_logged_in'],
    $_SESSION['admin_users_csrf_token'],
    $_SESSION['admin_messages_csrf_token']
);

// Regenerate the session ID.
session_regenerate_id(true);

// Redirect to the administrator login page.
header('Location: index.php');
exit;
