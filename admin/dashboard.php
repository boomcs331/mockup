<?php
session_start();

// ตรวจสอบการ login และสิทธิ์
if (!isset($_SESSION['isLoggedIn']) || $_SESSION['userRole'] !== 'admin') {
    header('Location: ../login/login.php');
    exit;
}

$username = $_SESSION['username'];
$userRole = $_SESSION['userRole'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CCI</title>
    
    <!-- Bootstrap CSS -->
    <link href="../lib/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome CSS -->
    <link href="../lib/fontawesome/css/all.min.css" rel="stylesheet">
    
    <!-- Dashboard CSS -->
    <link href="../lib/css/dashboard.css" rel="stylesheet">
</head>
<body>
    <?php include '../components/navbar.php'; ?>
    
    <div class="container-fluid mt-4">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</h2>
                    <div class="text-muted"><?= date('d/m/Y H:i') ?></div>
                </div>
            </div>
        </div>

        <!-- User Info Row -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                <i class="fas fa-user-circle fa-4x text-primary"></i>
                            </div>
                            <div class="col-md-6">
                                <h4 class="mb-1"><?= htmlspecialchars($username) ?></h4>
                                <span class="badge bg-success mb-2">ผู้ดูแลระบบ</span>
                                <p class="text-muted mb-0">Administrator Access</p>
                            </div>
                            <div class="col-md-4">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="text-success fw-bold">ออนไลน์</div>
                                        <small class="text-muted">สถานะ</small>
                                    </div>
                                    <div class="col-4">
                                        <div class="fw-bold"><?= date('H:i') ?></div>
                                        <small class="text-muted">เข้าสู่ระบบ</small>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-primary fw-bold">5</div>
                                        <small class="text-muted">เมนู</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Cards Section -->
        <div class="row mb-3">
            <div class="col-12">
                <h4><i class="fas fa-th-large me-2"></i>เมนูการจัดการ</h4>
            </div>
        </div>
        
        <div class="row">
            <!-- จัดการผู้ใช้ -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm menu-card">
                    <div class="card-body text-center">
                        <div class="menu-icon mb-3">
                            <i class="fas fa-users fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">จัดการผู้ใช้</h5>
                        <p class="card-text text-muted">เพิ่ม แก้ไข ลบ ข้อมูลผู้ใช้งาน</p>
                        <a href="users.php" class="btn btn-primary">
                            <i class="fas fa-arrow-right me-1"></i>เข้าสู่เมนู
                        </a>
                    </div>
                </div>
            </div>

            <!-- รายงาน -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm menu-card">
                    <div class="card-body text-center">
                        <div class="menu-icon mb-3">
                            <i class="fas fa-chart-bar fa-3x text-success"></i>
                        </div>
                        <h5 class="card-title">รายงาน</h5>
                        <p class="card-text text-muted">ดูรายงานและสถิติการใช้งาน</p>
                        <a href="reports.php" class="btn btn-success">
                            <i class="fas fa-arrow-right me-1"></i>เข้าสู่เมนู
                        </a>
                    </div>
                </div>
            </div>

            <!-- ตั้งค่าระบบ -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm menu-card">
                    <div class="card-body text-center">
                        <div class="menu-icon mb-3">
                            <i class="fas fa-cogs fa-3x text-warning"></i>
                        </div>
                        <h5 class="card-title">ตั้งค่าระบบ</h5>
                        <p class="card-text text-muted">กำหนดค่าและการตั้งค่าระบบ</p>
                        <a href="settings.php" class="btn btn-warning">
                            <i class="fas fa-arrow-right me-1"></i>เข้าสู่เมนู
                        </a>
                    </div>
                </div>
            </div>

            <!-- ความปลอดภัย -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm menu-card">
                    <div class="card-body text-center">
                        <div class="menu-icon mb-3">
                            <i class="fas fa-shield-alt fa-3x text-danger"></i>
                        </div>
                        <h5 class="card-title">ความปลอดภัย</h5>
                        <p class="card-text text-muted">จัดการความปลอดภัยและสิทธิ์</p>
                        <a href="security.php" class="btn btn-danger">
                            <i class="fas fa-arrow-right me-1"></i>เข้าสู่เมนู
                        </a>
                    </div>
                </div>
            </div>

            <!-- PC Dashboard -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm menu-card">
                    <div class="card-body text-center">
                        <div class="menu-icon mb-3">
                            <i class="fas fa-desktop fa-3x text-info"></i>
                        </div>
                        <h5 class="card-title">PC Dashboard</h5>
                        <p class="card-text text-muted">เข้าสู่หน้า PC Dashboard</p>
                        <a href="../pc/dashboard.php" class="btn btn-info">
                            <i class="fas fa-arrow-right me-1"></i>เข้าสู่เมนู
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    
    <style>
    .menu-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }
    
    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    }
    
    .menu-icon {
        transition: transform 0.3s ease;
    }
    
    .menu-card:hover .menu-icon {
        transform: scale(1.1);
    }
    
    .user-avatar {
        transition: transform 0.3s ease;
    }
    
    .user-avatar:hover {
        transform: scale(1.05);
    }
    </style>
</body>
</html>