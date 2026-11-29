<?php
require_once __DIR__ . '/config.php';
requireAdmin();

$pdo = getDBConnection();

$stats = [];
$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$stats['users'] = (int) $stmt->fetchColumn();
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'pending'");
$stats['pending'] = (int) $stmt->fetchColumn();
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'approved'");
$stats['approved'] = (int) $stmt->fetchColumn();
$stmt = $pdo->query("SELECT COUNT(*) FROM contacts");
$stats['contacts'] = (int) $stmt->fetchColumn();

$currentPage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SecuraAI</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include __DIR__ . '/includes/nav.php'; ?>

    <div class="dashboard">
        <div class="dashboard-header">
            <div class="container">
                <div class="dashboard-header-content">
                    <div class="dashboard-hero">
                        <div class="hero-badge">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Admin Panel</span>
                        </div>
                        <h1 class="dashboard-title">System Overview</h1>
                        <p class="hero-subtitle">Metrics and statistics for SecuraAI</p>
                        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1rem;">
                            <a href="users.php" class="btn btn-secondary btn-sm"><i class="fas fa-users"></i> Users</a>
                            <a href="messages.php" class="btn btn-secondary btn-sm"><i class="fas fa-inbox"></i> Messages</a>
                        </div>
                    </div>
                    <div class="user-info">
                        <div class="user-avatar"><i class="fas fa-user-shield"></i></div>
                        <div>
                            <div class="user-name"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></div>
                            <div class="user-email">Administrator</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="metrics-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                <div class="card" style="padding: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 56px; height: 56px; border-radius: 12px; background: rgba(0, 240, 255, 0.2); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-users" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                        </div>
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.875rem;">Registered Users</div>
                            <div style="font-size: 2rem; font-weight: 700; color: var(--text-primary);"><?php echo $stats['users']; ?></div>
                        </div>
                    </div>
                </div>
                <div class="card" style="padding: 1.5rem; <?php echo $stats['pending'] > 0 ? 'border: 1px solid var(--warning-color);' : ''; ?>">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 56px; height: 56px; border-radius: 12px; background: rgba(255, 170, 0, 0.2); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user-clock" style="font-size: 1.5rem; color: var(--warning-color);"></i>
                        </div>
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.875rem;">Pending Requests</div>
                            <div style="font-size: 2rem; font-weight: 700; color: var(--warning-color);"><?php echo $stats['pending']; ?></div>
                        </div>
                    </div>
                    <?php if ($stats['pending'] > 0): ?>
                    <a href="users.php" style="display: block; margin-top: 0.75rem; color: var(--warning-color); font-size: 0.85rem; text-decoration: none;">
                        <i class="fas fa-arrow-right"></i> Review Requests
                    </a>
                    <?php endif; ?>
                </div>
                <div class="card" style="padding: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 56px; height: 56px; border-radius: 12px; background: rgba(0, 255, 136, 0.2); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user-check" style="font-size: 1.5rem; color: var(--success-color);"></i>
                        </div>
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.875rem;">Approved Users</div>
                            <div style="font-size: 2rem; font-weight: 700; color: var(--success-color);"><?php echo $stats['approved']; ?></div>
                        </div>
                    </div>
                </div>
                <a href="messages.php" class="card" style="padding: 1.5rem; text-decoration: none; color: inherit; display: block; transition: transform 0.2s, box-shadow 0.2s;" title="Open inbox">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 56px; height: 56px; border-radius: 12px; background: rgba(255, 0, 255, 0.2); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-envelope" style="font-size: 1.5rem; color: var(--accent-purple);"></i>
                        </div>
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.875rem;">Contact Messages</div>
                            <div style="font-size: 2rem; font-weight: 700; color: var(--text-primary);"><?php echo $stats['contacts']; ?></div>
                        </div>
                    </div>
                    <span style="display: block; margin-top: 0.75rem; color: var(--accent-purple); font-size: 0.85rem;">
                        <i class="fas fa-arrow-right"></i> Open inbox
                    </span>
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><i class="fas fa-link"></i> Quick Actions</h2>
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                    <a href="users.php" class="btn btn-primary"><i class="fas fa-users"></i> Manage Users</a>
                    <a href="messages.php" class="btn btn-primary" style="background: rgba(255, 0, 255, 0.25); border: 1px solid var(--accent-purple);"><i class="fas fa-inbox"></i> Contact Messages</a>
                    <a href="../index.php" class="btn btn-secondary"><i class="fas fa-external-link-alt"></i> View Site</a>
                </div>
            </div>
        </div>
    </div>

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
