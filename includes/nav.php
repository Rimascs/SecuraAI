<?php
/**
 * Shared Navigation - Shows Login/Sign Up when logged out, Dashboard/Logout when logged in
 * Requires: $currentPage (home|about|faq|contact|login|register)
 */
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'];
?>
<nav class="navbar">
    <div class="container">
        <div class="nav-brand">
            <i class="fas fa-shield-alt"></i>
            <span>SecuraAI</span>
        </div>
        <ul class="nav-menu">
            <li><a href="index.php" class="<?php echo ($currentPage ?? '') === 'home' ? 'active' : ''; ?>">Home</a></li>
            <li><a href="about.php" class="<?php echo ($currentPage ?? '') === 'about' ? 'active' : ''; ?>">About</a></li>
            <li><a href="faq.php" class="<?php echo ($currentPage ?? '') === 'faq' ? 'active' : ''; ?>">FAQ</a></li>
            <li><a href="contact.php" class="<?php echo ($currentPage ?? '') === 'contact' ? 'active' : ''; ?>">Contact</a></li>
            <?php if ($isLoggedIn): ?>
            <li><a href="dashboard.php" class="<?php echo ($currentPage ?? '') === 'dashboard' ? 'active' : ''; ?>">Dashboard</a></li>
            <li><a href="logout.php" class="btn-nav-login" onclick="return confirm('Are you sure you want to logout?');">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a></li>
            <?php else: ?>
            <li><a href="login.php" class="<?php echo ($currentPage ?? '') === 'login' ? 'active ' : ''; ?>btn-nav-login">Login</a></li>
            <li><a href="register.php" class="<?php echo ($currentPage ?? '') === 'register' ? 'active ' : ''; ?>btn-nav-register">Sign Up</a></li>
            <?php endif; ?>
        </ul>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>
