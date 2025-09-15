<?php
session_start();
if (!isset($_SESSION['isLoggedIn']) || ($_SESSION['userRole'] !== 'pc' && $_SESSION['userRole'] !== 'admin')) {
    header('Location: ../login/login.php');
    exit;
}

// Sample data
$reports = [
    ['id' => 1, 'name' => 'สกรู M6x20', 'current' => 0, 'min' => 50, 'max' => 500, 'status' => 'หมด', 'last_update' => '2024-01-15'],
    ['id' => 2, 'name' => 'แผ่นเหล็ก 2mm', 'current' => 25, 'min' => 10, 'max' => 100, 'status' => 'ปกติ', 'last_update' => '2024-01-16'],
    ['id' => 3, 'name' => 'สายไฟ 2.5mm', 'current' => 8, 'min' => 20, 'max' => 200, 'status' => 'เหลือน้อย', 'last_update' => '2024-01-17'],
    ['id' => 4, 'name' => 'ท่อ PVC 4 นิ้ว', 'current' => 150, 'min' => 30, 'max' => 100, 'status' => 'เกิน', 'last_update' => '2024-01-18'],
    ['id' => 5, 'name' => 'น็อต M8x30', 'current' => 75, 'min' => 50, 'max' => 300, 'status' => 'ปกติ', 'last_update' => '2024-01-19']
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงานสต็อก - CCI</title>
    <link href="../lib/css/bootstrap.min.css" rel="stylesheet">
    <link href="../lib/fontawesome/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../components/navbar.php'; ?>
    
    <div class="container-fluid mt-4">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h2><i class="fas fa-chart-line me-2"></i>รายงานสต็อก</h2>
                <button class="btn btn-success" onclick="exportReport()">
                    <i class="fas fa-download"></i> ส่งออกรายงาน
                </button>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="row mb-4">
            <div class="col-md-3">
                <input type="date" class="form-control" id="reportDateFrom">
            </div>
            <div class="col-md-3">
                <input type="date" class="form-control" id="reportDateTo">
            </div>
            <div class="col-md-3">
                <select class="form-select" id="reportStatusFilter">
                    <option value="">ทุกสถานะ</option>
                    <option value="หมด">หมด</option>
                    <option value="เหลือน้อย">เหลือน้อย</option>
                    <option value="ปกติ">ปกติ</option>
                    <option value="เกิน">เกิน</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-danger" onclick="generateReport()">
                    <i class="fas fa-chart-bar"></i> สร้างรายงาน
                </button>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>กราฟสถานะสต็อก</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="bg-danger text-white p-3 rounded">
                                    <h4>1</h4>
                                    <p>หมด (20%)</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="bg-warning text-white p-3 rounded">
                                    <h4>1</h4>
                                    <p>เหลือน้อย (20%)</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="bg-success text-white p-3 rounded">
                                    <h4>2</h4>
                                    <p>ปกติ (40%)</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="bg-info text-white p-3 rounded">
                                    <h4>1</h4>
                                    <p>เกิน (20%)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Table -->
        <div class="card">
            <div class="card-header">
                <h5>รายงานรายละเอียด</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>รหัส</th>
                            <th>ชื่อวัสดุ</th>
                            <th>จำนวนปัจจุบัน</th>
                            <th>ขั้นต่ำ</th>
                            <th>ขั้นสูง</th>
                            <th>สถานะ</th>
                            <th>อัปเดตล่าสุด</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($reports as $report): ?>
                        <tr>
                            <td><?= $report['id'] ?></td>
                            <td><?= $report['name'] ?></td>
                            <td><?= number_format($report['current']) ?></td>
                            <td><?= number_format($report['min']) ?></td>
                            <td><?= number_format($report['max']) ?></td>
                            <td>
                                <?php
                                $badgeClass = '';
                                switch($report['status']) {
                                    case 'หมด': $badgeClass = 'bg-danger'; break;
                                    case 'เหลือน้อย': $badgeClass = 'bg-warning'; break;
                                    case 'ปกติ': $badgeClass = 'bg-success'; break;
                                    case 'เกิน': $badgeClass = 'bg-info'; break;
                                }
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= $report['status'] ?></span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($report['last_update'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item"><a class="page-link" href="#">ก่อนหน้า</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">ถัดไป</a></li>
            </ul>
        </nav>
    </div>

    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <script>
        function generateReport() {
            console.log('Report generated');
        }
        
        function exportReport() {
            console.log('Report exported');
        }
    </script>
</body>
</html>