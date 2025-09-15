<?php
if (!isset($_SESSION)) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$userRole = $_SESSION['userRole'] ?? '';
$username = $_SESSION['username'] ?? '';
?>

<!-- Navbar CSS -->
<link href="../lib/css/navbar.css" rel="stylesheet">

<nav class="navbar">
    <div class="navbar-brand">
        <a href="#" class="brand-link">
            <i class="fas fa-shield-alt"></i> CCI System
        </a>
    </div>

    <div class="navbar-menu">
        <?php if ($userRole === 'admin'): ?>
            <a class="nav-link" href="../admin/dashboard.php">
                <i class="fas fa-tachometer-alt"></i>Dashboard
            </a>
            <a class="nav-link" href="../admin/users.php">
                <i class="fas fa-users"></i>จัดการผู้ใช้
            </a>
            <a class="nav-link" href="../admin/reports.php">
                <i class="fas fa-chart-bar"></i>รายงาน
            </a>
        <?php elseif ($userRole === 'pc'): ?>
            <a class="nav-link" href="../pc/dashboard.php">
                <i class="fas fa-desktop"></i>Dashboard
            </a>
            <a class="nav-link" href="../pc/tasks.php">
                <i class="fas fa-tasks"></i>งานของฉัน
            </a>
        <?php endif; ?>
    </div>

    <div class="navbar-user">
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <span><?= htmlspecialchars($username) ?></span>
            <span class="user-badge"><?= strtoupper($userRole) ?></span>
        </div>
        
        <div class="nav-dropdown">
            <span class="dropdown-toggle nav-link">
                <i class="fas fa-chevron-down"></i>
            </span>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="../profile.php">
                    <i class="fas fa-user"></i> โปรไฟล์
                </a>
                <a class="dropdown-item" href="../settings.php">
                    <i class="fas fa-cog"></i> ตั้งค่า
                </a>
                <a class="dropdown-item logout-btn" href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> ออกจากระบบ
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
// Dropdown toggle
document.querySelector('.dropdown-toggle').addEventListener('click', function() {
    const menu = document.querySelector('.dropdown-menu');
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
});

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.nav-dropdown')) {
        document.querySelector('.dropdown-menu').style.display = 'none';
    }
});
</script>