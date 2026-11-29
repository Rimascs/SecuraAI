
<?php
session_start();
require_once __DIR__ . '/config/database.php';

$currentPage = 'contact';

$error = '';
$success = '';
$errors = [];

$name = '';
$email = '';
$subject = '';
$message = '';

// Display success message after redirect.
if (!empty($_SESSION['contact_success'])) {
    $success = $_SESSION['contact_success'];
    unset($_SESSION['contact_success']);
}

// Generate CSRF token.
if (empty($_SESSION['contact_csrf_token'])) {
    $_SESSION['contact_csrf_token'] =
        bin2hex(random_bytes(32));
}

// Allowed subject values.
$allowedSubjects = [
    'technical',
    'billing',
    'feature',
    'bug',
    'other'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate input types.
    $name = is_string($_POST['name'] ?? null)
        ? trim($_POST['name'])
        : '';

    $email = is_string($_POST['email'] ?? null)
        ? trim($_POST['email'])
        : '';

    $subject = is_string($_POST['subject'] ?? null)
        ? trim($_POST['subject'])
        : '';

    $message = is_string($_POST['message'] ?? null)
        ? trim($_POST['message'])
        : '';

    $csrfToken = is_string($_POST['csrf_token'] ?? null)
        ? $_POST['csrf_token']
        : '';

    // CSRF protection.
    if (!hash_equals(
        $_SESSION['contact_csrf_token'],
        $csrfToken
    )) {
        $errors['csrf'] =
            'Invalid request. Please refresh the page and try again.';
    }

    // Name validation.
    if ($name === '') {
        $errors['name'] = 'Name is required.';
    } elseif (strlen($name) > 100) {
        $errors['name'] = 'Name is too long.';
    }

    // Email validation.
    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] =
            'Please enter a valid email address.';
    } elseif (strlen($email) > 100) {
        $errors['email'] = 'Email address is too long.';
    }

    // Subject validation.
    if ($subject === '') {
        $errors['subject'] = 'Subject is required.';
    } elseif (!in_array($subject, $allowedSubjects, true)) {
        $errors['subject'] = 'Please select a valid subject.';
    }

    // Message validation.
    if ($message === '') {
        $errors['message'] = 'Message is required.';
    } elseif (strlen($message) > 5000) {
        $errors['message'] =
            'Message is too long. Please shorten your message.';
    }

    // Save the message.
    if (empty($errors)) {
        try {

            $pdo = getDBConnection();

            $stmt = $pdo->prepare(
                "INSERT INTO contacts
                (name, email, subject, message)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $name,
                $email,
                $subject,
                $message
            ]);

            $_SESSION['contact_success'] =
                'Your message has been sent successfully! We will contact you soon.';

            // Regenerate CSRF token.
            $_SESSION['contact_csrf_token'] =
                bin2hex(random_bytes(32));

            // Prevent duplicate submission on refresh.
            header('Location: contact.php', true, 303);
            exit;

        } catch (PDOException $e) {

            // Avoid exposing database information.
            error_log('SecuraAI: Contact message submission failed.');

            $error =
                'An error occurred while sending. Please try again later.';
        }
    }

    if (!empty($errors)) {
        $error = implode(' ', array_values($errors));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Contact Us - SecuraAI</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- Navigation -->
    <?php include __DIR__ . '/includes/nav.php'; ?>

    <!-- Contact Form -->
    <section class="form-container" id="contact-form">

        <div class="form-wrapper" style="max-width: 800px;">

            <h2 class="form-title">
                Send us a Message
            </h2>

            <p class="form-subtitle">
                Submit a message for review by the local administrator. No automatic confirmation email is sent.
            </p>

            <?php if ($success): ?>

                <div class="alert alert-success">
                    <?php echo htmlspecialchars(
                        $success,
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

            <form id="contactForm"
                  class="contact-form"
                  method="POST"
                  action="contact.php">

                <!-- CSRF Protection -->
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars(
                        $_SESSION['contact_csrf_token'],
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    ); ?>"
                >

                <!-- Full Name -->
                <div class="form-group">

                    <label for="name">
                        <i class="fas fa-user"></i>
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your name"
                        autocomplete="name"
                        maxlength="100"
                        required
                        value="<?php echo htmlspecialchars(
                            $name,
                            ENT_QUOTES | ENT_SUBSTITUTE,
                            'UTF-8'
                        ); ?>"
                        <?php if (isset($errors['name'])): ?>
                            class="input-error"
                        <?php endif; ?>
                    >

                    <?php if (isset($errors['name'])): ?>

                        <span class="field-error">
                            <?php echo htmlspecialchars(
                                $errors['name'],
                                ENT_QUOTES | ENT_SUBSTITUTE,
                                'UTF-8'
                            ); ?>
                        </span>

                    <?php endif; ?>

                </div>

                <!-- Email Address -->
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
                        value="<?php echo htmlspecialchars(
                            $email,
                            ENT_QUOTES | ENT_SUBSTITUTE,
                            'UTF-8'
                        ); ?>"
                        <?php if (isset($errors['email'])): ?>
                            class="input-error"
                        <?php endif; ?>
                    >

                    <?php if (isset($errors['email'])): ?>

                        <span class="field-error">
                            <?php echo htmlspecialchars(
                                $errors['email'],
                                ENT_QUOTES | ENT_SUBSTITUTE,
                                'UTF-8'
                            ); ?>
                        </span>

                    <?php endif; ?>

                </div>

                <!-- Subject -->
                <div class="form-group">

                    <label for="subject">
                        <i class="fas fa-tag"></i>
                        Subject
                    </label>

                    <select
                        id="subject"
                        name="subject"
                        required
                        <?php if (isset($errors['subject'])): ?>
                            class="input-error"
                        <?php endif; ?>
                    >

                        <option value="">
                            Select a subject
                        </option>

                        <option value="technical"
                            <?php echo $subject === 'technical'
                                ? 'selected' : ''; ?>>
                            Technical Support
                        </option>

                        <option value="billing"
                            <?php echo $subject === 'billing'
                                ? 'selected' : ''; ?>>
                            Billing Inquiry
                        </option>

                        <option value="feature"
                            <?php echo $subject === 'feature'
                                ? 'selected' : ''; ?>>
                            Feature Request
                        </option>

                        <option value="bug"
                            <?php echo $subject === 'bug'
                                ? 'selected' : ''; ?>>
                            Bug Report
                        </option>

                        <option value="other"
                            <?php echo $subject === 'other'
                                ? 'selected' : ''; ?>>
                            Other
                        </option>

                    </select>

                    <?php if (isset($errors['subject'])): ?>

                        <span class="field-error">
                            <?php echo htmlspecialchars(
                                $errors['subject'],
                                ENT_QUOTES | ENT_SUBSTITUTE,
                                'UTF-8'
                            ); ?>
                        </span>

                    <?php endif; ?>

                </div>

                <!-- Message -->
                <div class="form-group">

                    <label for="message">
                        <i class="fas fa-comment"></i>
                        Message
                    </label>

                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        placeholder="Enter your message"
                        maxlength="5000"
                        required
                        <?php if (isset($errors['message'])): ?>
                            class="input-error"
                        <?php endif; ?>
                    ><?php echo htmlspecialchars(
                        $message,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    ); ?></textarea>

                    <?php if (isset($errors['message'])): ?>

                        <span class="field-error">
                            <?php echo htmlspecialchars(
                                $errors['message'],
                                ENT_QUOTES | ENT_SUBSTITUTE,
                                'UTF-8'
                            ); ?>
                        </span>

                    <?php endif; ?>

                </div>

                <button
                    type="submit"
                    class="btn btn-primary"
                    style="width: 100%;"
                >
                    <i class="fas fa-paper-plane"></i>
                    Send Message
                </button>

            </form>

        </div>

    </section>

    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="js/script.js"></script>

</body>
</html>
