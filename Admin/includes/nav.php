<?php
/**
 * Admin panel navigation - same style as main site
 * Requires: $currentPage (dashboard|users|messages)
 */
$adminNav = [
    ['url' => 'dashboard.php', 'label' => 'Dashboard', 'icon' => 'fas fa-tachometer-alt'],
    ['url' => 'users.php', 'label' => 'Users', 'icon' => 'fas fa-users'],
    ['url' => 'messages.php', 'label' => 'Messages', 'icon' => 'fas fa-inbox'],
];
?>
<nav class="navbar">
    <div class="container">
        <a href="dashboard.php" class="nav-brand" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-shield-alt"></i>
            <span>SecuraAI - Admin</span>
        </a>
        <ul class="nav-menu">
            <?php foreach ($adminNav as $item): ?>
            <li>
                <a href="<?php echo htmlspecialchars($item['url']); ?>" class="<?php echo ($currentPage ?? '') === basename($item['url'], '.php') ? 'active' : ''; ?>">
                    <i class="<?php echo $item['icon']; ?>"></i> <?php echo htmlspecialchars($item['label']); ?>
                </a>
            </li>
            <?php endforeach; ?>
            <li><a href="../index.php" title="View site"><i class="fas fa-external-link-alt"></i> View Site</a></li>
            <li><a href="logout.php" class="btn-nav-login" onclick="return confirm('Are you sure you want to logout?');">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a></li>
        </ul>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>
