<?php
/**
 * Terms and Conditions — edit the HTML inside the <div class="terms-body"> block below
 * to change what visitors see. Safe to use normal HTML (headings, lists, links, paragraphs).
 */
session_start();
$currentPage = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms and Conditions - SecuraAI</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include __DIR__ . '/includes/nav.php'; ?>

    <section class="features" style="padding: 4rem 0 5rem;">
        <div class="container" style="max-width: 820px;">
            <h1 class="section-title" style="margin-bottom: 0.5rem; text-align: left;">Terms and Conditions</h1>
            <p style="color: var(--text-muted); margin-bottom: 2rem; font-size: 0.9rem;">
                <i class="fas fa-calendar-alt"></i> Last updated: April 2026 &nbsp;·&nbsp;
                <a href="register.php" style="color: var(--primary-color);">Back to registration</a>
            </p>

            <!-- ===================== EDIT BELOW (your terms) ===================== -->
            <div class="terms-body" style="color: var(--text-secondary); line-height: 1.75; font-size: 1rem;">

                <h2 style="color: var(--text-primary); font-size: 1.25rem; margin: 2rem 0 0.75rem;">1. Acceptance of terms</h2>
                <p>By accessing or using SecuraAI (“the Service”), you agree to be bound by these Terms and Conditions. If you do not agree, do not use the Service.</p>

                <h2 style="color: var(--text-primary); font-size: 1.25rem; margin: 2rem 0 0.75rem;">2. Use of the service</h2>
                <p>You agree to use the Service only for lawful purposes and in accordance with these terms. You must not misuse the Service or attempt to disrupt its security or availability.</p>
                <ul style="margin: 0.5rem 0 1rem 1.25rem;">
                    <li>You are responsible for maintaining the confidentiality of your account credentials.</li>
                    <li>You are responsible for all activity that occurs under your account.</li>
                    <li>You must provide accurate information when registering.</li>
                </ul>

                <h2 style="color: var(--text-primary); font-size: 1.25rem; margin: 2rem 0 0.75rem;">3. Data and privacy</h2>
                <p>Your use of the Service may involve processing of datasets and account information. You acknowledge that you have the right to upload any data you submit and that its use complies with applicable laws and institutional policies.</p>

                <h2 style="color: var(--text-primary); font-size: 1.25rem; margin: 2rem 0 0.75rem;">4. Disclaimers</h2>
                <p>The Service is provided “as is” for research and educational purposes unless otherwise agreed. SecuraAI and its operators make no warranties regarding uninterrupted access or fitness for a particular purpose.</p>

                <h2 style="color: var(--text-primary); font-size: 1.25rem; margin: 2rem 0 0.75rem;">5. Changes</h2>
                <p>We may update these terms from time to time. Continued use of the Service after changes constitutes acceptance of the revised terms.</p>

                <h2 style="color: var(--text-primary); font-size: 1.25rem; margin: 2rem 0 0.75rem;">6. Contact</h2>
                <p>For questions about these terms, please use the <a href="contact.php" style="color: var(--primary-color);">Contact</a> page.</p>

                <!-- Replace or add sections above as needed (headings, paragraphs, lists, links). -->

            </div>
            <!-- ===================== END EDITABLE TERMS ===================== -->

        </div>
    </section>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>
