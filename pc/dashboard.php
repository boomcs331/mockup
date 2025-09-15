<?php
session_start();

// ตรวจสอบการ login และสิทธิ์
if (!isset($_SESSION['isLoggedIn']) || ($_SESSION['userRole'] !== 'pc' && $_SESSION['userRole'] !== 'admin')) {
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
    <title>PC Dashboard - CCI</title>
    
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
                    <h2><i class="fas fa-desktop me-2"></i>PC Dashboard</h2>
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
                                <i class="fas fa-user-circle fa-4x text-info"></i>
                            </div>
                            <div class="col-md-6">
                                <h4 class="mb-1"><?= htmlspecialchars($username) ?></h4>
                                <span class="badge bg-info mb-2">ผู้ใช้งาน PC</span>
                                <p class="text-muted mb-0">PC User Access</p>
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
                                        <div class="text-info fw-bold">7</div>
                                        <small class="text-muted">เมนู</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Issue Summary -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-arrow-up me-2"></i>สรุปการจ่ายออกวันนี้</h5>
                        <a href="material-issue.php" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-eye me-1"></i>ดูทั้งหมด
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-3 text-center">
                                <h4 class="text-secondary mb-0">15</h4>
                                <small class="text-muted">รายการทั้งหมด</small>
                            </div>
                            <div class="col-3 text-center border-start">
                                <h4 class="text-primary mb-0">8</h4>
                                <small class="text-muted">หักสต็อก</small>
                            </div>
                            <div class="col-3 text-center border-start">
                                <h4 class="text-warning mb-0">4</h4>
                                <small class="text-muted">แบ็คออเดอร์</small>
                            </div>
                            <div class="col-3 text-center border-start">
                                <h4 class="text-info mb-0">3</h4>
                                <small class="text-muted">ใบสั่งผลิต</small>
                            </div>
                        </div>
                        <div class="progress mb-2" style="height: 15px;">
                            <div class="progress-bar bg-primary" style="width: 53%" title="หักสต็อก 53%">53%</div>
                            <div class="progress-bar bg-warning" style="width: 27%" title="แบ็คออเดอร์ 27%">27%</div>
                            <div class="progress-bar bg-info" style="width: 20%" title="ใบสั่งผลิต 20%">20%</div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <small class="text-muted">รายการล่าสุด:</small>
                                <div class="mt-1">
                                    <span class="badge bg-primary me-1">PC001</span>
                                    <small>หักสต็อก 50 ชิ้น</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">เวลา:</small>
                                <div class="mt-1">
                                    <small class="fw-bold"><?= date('H:i') ?></small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">ผู้รับ:</small>
                                <div class="mt-1">
                                    <small>แผนกผลิต A</small>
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
                <h4><i class="fas fa-th-large me-2"></i>เมนูจัดการวัสดุ</h4>
            </div>
        </div>
        
        <div class="row">
            <!-- Material -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm menu-card">
                    <div class="card-body text-center">
                        <div class="menu-icon mb-3">
                            <i class="fas fa-boxes fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">รายการสินค้า</h5>
                        <p class="card-text text-muted">แสดงรายการสินค้าทั้งหมด</p>
                        <a href="material.php" class="btn btn-primary">
                            <i class="fas fa-arrow-right me-1"></i>เข้าสู่เมนู
                        </a>
                    </div>
                </div>
            </div>

            <!-- Material Transaction -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm menu-card">
                    <div class="card-body text-center">
                        <div class="menu-icon mb-3">
                            <i class="fas fa-exchange-alt fa-3x text-success"></i>
                        </div>
                        <h5 class="card-title">รายการเข้า-ออก</h5>
                        <p class="card-text text-muted">รายการรับเข้าและจ่ายออก</p>
                        <a href="material-transaction.php" class="btn btn-success">
                            <i class="fas fa-arrow-right me-1"></i>เข้าสู่เมนู
                        </a>
                    </div>
                </div>
            </div>

            <!-- Material Stock -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm menu-card">
                    <div class="card-body text-center">
                        <div class="menu-icon mb-3">
                            <i class="fas fa-warehouse fa-3x text-warning"></i>
                        </div>
                        <h5 class="card-title">สถานะสต็อก</h5>
                        <p class="card-text text-muted">ตรวจสอบสถานะสต็อกสินค้า</p>
                        <a href="material-stock.php" class="btn btn-warning">
                            <i class="fas fa-arrow-right me-1"></i>เข้าสู่เมนู
                        </a>
                    </div>
                </div>
            </div>

            <!-- Material Report -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm menu-card">
                    <div class="card-body text-center">
                        <div class="menu-icon mb-3">
                            <i class="fas fa-chart-line fa-3x text-danger"></i>
                        </div>
                        <h5 class="card-title">รายงานสต็อก</h5>
                        <p class="card-text text-muted">รายงานสถานะสต็อกสินค้า</p>
                        <a href="material-report.php" class="btn btn-danger">
                            <i class="fas fa-arrow-right me-1"></i>เข้าสู่เมนู
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Additional Menu Row -->
        <div class="row">
            <!-- Material Receive -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm menu-card">
                    <div class="card-body text-center">
                        <div class="menu-icon mb-3">
                            <i class="fas fa-arrow-down fa-3x text-info"></i>
                        </div>
                        <h5 class="card-title">รับเข้าสินค้า</h5>
                        <p class="card-text text-muted">บันทึกการรับเข้าสินค้า</p>
                        <a href="material-receive.php" class="btn btn-info">
                            <i class="fas fa-arrow-right me-1"></i>เข้าสู่เมนู
                        </a>
                    </div>
                </div>
            </div>

            <!-- Material Issue -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm menu-card">
                    <div class="card-body text-center">
                        <div class="menu-icon mb-3">
                            <i class="fas fa-arrow-up fa-3x text-secondary"></i>
                        </div>
                        <h5 class="card-title">จ่ายออกสินค้า</h5>
                        <p class="card-text text-muted">บันทึกการจ่ายออกสินค้า</p>
                        <a href="material-issue.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-right me-1"></i>เข้าสู่เมนู
                        </a>
                    </div>
                </div>
            </div>

            <!-- Work Order -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm menu-card">
                    <div class="card-body text-center">
                        <div class="menu-icon mb-3">
                            <i class="fas fa-clipboard-list fa-3x text-dark"></i>
                        </div>
                        <h5 class="card-title">ใบจัดงาน</h5>
                        <p class="card-text text-muted">จัดการใบสั่งงานและแผนการผลิต</p>
                        <a href="work-order.php" class="btn btn-dark">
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