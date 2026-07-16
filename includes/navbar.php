<?php
require_once dirname(__DIR__) . '/config/session.php';
?>
<nav class="navbar">
    <div class="nav-container">
        <div class="nav-brand">
            <a href="<?php echo isLoggedIn() ? '../dashboard/dashboard.php' : '../index.php'; ?>">
                <span class="brand-icon"></span>
                <span class="brand-text">Finance Tracker</span>
            </a>
        </div>
        
        <?php if (isLoggedIn()): ?>
            <div class="nav-menu">
                <ul>
                    <li><a href="../dashboard/dashboard.php">Dashboard</a></li>
                    <li><a href="../transactions/transactions.php">My Data</a></li>
                    <li><a href="../dashboard/charts.php">My Charts</a></li>
                </ul>
            </div>
            <div class="nav-user">
                <span class="user-name">👤 <?php echo htmlspecialchars(getCurrentUserName()); ?></span>
                <a href="../auth/logout.php" class="btn-logout">Logout</a>
            </div>
        <?php endif; ?>
    </div>
</nav>