<?php
session_start();
if (!isset($_SESSION['isLoggedIn']) || ($_SESSION['userRole'] !== 'pc' && $_SESSION['userRole'] !== 'admin')) {
    header('Location: ../login/login.php');
    exit;
}

// Sample materials for dropdown
$materials = [
    ['product_code' => 'PC001', 'product_name' => 'สกรู M6x20', 'unit' => 'PCS', 'stock' => 850, 'packing' => 120],
    ['product_code' => 'PC002', 'product_name' => 'แผ่นเหล็ก 2mm', 'unit' => 'PCS', 'stock' => 45, 'packing' => 50],
    ['product_code' => 'PC003', 'product_name' => 'น็อต M8x30', 'unit' => 'PCS', 'stock' => 120, 'packing' => 100],
    ['product_code' => 'PC004', 'product_name' => 'สกรู M8x25', 'unit' => 'PCS', 'stock' => 300, 'packing' => 150],
    ['product_code' => 'PC005', 'product_name' => 'แผ่นอลูมิเนียม 3mm', 'unit' => 'PCS', 'stock' => 25, 'packing' => 25],
    ['product_code' => 'PC006', 'product_name' => 'แผ่นอลูมิเนียม 5mm', 'unit' => 'PCS', 'stock' => 80, 'packing' => 40],
    ['product_code' => 'PC007', 'product_name' => 'น็อต M10x40', 'unit' => 'PCS', 'stock' => 200, 'packing' => 80]
];
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จ่ายออกสินค้า - PC Dashboard</title>
    <link href="../lib/css/bootstrap.min.css" rel="stylesheet">
    <link href="../lib/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <?php include '../components/navbar.php'; ?>

    <div class="container-fluid mt-4">
        <div class="row mb-4">
            <div class="col-12">
                <h2><i class="fas fa-arrow-up me-2"></i>จ่ายออกสินค้า</h2>
                <p class="text-muted">บันทึกการจ่ายออกสินค้าจากคลัง</p>
            </div>
        </div>

        <!-- Issue Type Selection -->
        <div class="row mb-4">
            <div class="col-12">
                <h5 class="mb-3"><i class="fas fa-list me-2"></i>เลือกประเภทการจ่ายออก</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="card border-success issue-type-card h-100" onclick="selectIssueType('production')">
                            <div class="card-body text-center p-3">
                                <i class="fas fa-cogs fa-2x text-success mb-2"></i>
                                <h6 class="mb-1">สั่งผลิตสินค้า</h6>
                                <small class="text-muted">สั่งผลิตสินค้าใหม่</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card border-warning issue-type-card h-100" onclick="selectIssueType('backorder')">
                            <div class="card-body text-center p-3">
                                <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                                <h6 class="mb-1">จ่ายออกแบบ Backorder</h6>
                                <small class="text-muted">จ่ายออกเมื่อมีสต็อกเพิ่ม</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card border-primary issue-type-card h-100" onclick="selectIssueType('stock')">
                            <div class="card-body text-center p-3">
                                <i class="fas fa-minus-circle fa-2x text-primary mb-2"></i>
                                <h6 class="mb-1">จ่ายออกแบบตัดสต็อก</h6>
                                <small class="text-muted">จ่ายออกจากสต็อกที่มีอยู่</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Issue Form -->
        <div class="row" id="issueFormSection" style="display: none;">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center" id="formHeader">
                        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>ฟอร์มจ่ายออกสินค้า - <span id="issueTypeTitle"></span></h5>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetIssueType()">
                            <i class="fas fa-arrow-left me-1"></i>เลือกประเภทใหม่
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Form Section -->
                            <div class="col-lg-8">
                                <form id="issueForm">
                                    <input type="hidden" id="issueType" value="">

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">เลขที่จ่ายออก</label>
                                            <input type="text" class="form-control" id="issueNo" value="ISS<?= date('Ymd') ?>001" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">วันที่จ่ายออก</label>
                                            <input type="date" class="form-control" id="issueDate" value="<?= date('Y-m-d') ?>" required>
                                        </div>
                                    </div>

                                    <!-- Product Selection (for Backorder only) -->
                                    <div class="row mb-3" id="productSelection" style="display: none;">
                                        <div class="col-md-12">
                                            <label class="form-label">เลือกผลิตภัณฑ์</label>
                                            <select class="form-select" id="productSelect">
                                                <option value="">เลือกผลิตภัณฑ์</option>
                                                <option value="PRODA">ProductA/100/00001/01012025</option>
                                                <option value="PRODA">ProductA/100/00002/01012025</option>
                                                <option value="PRODA">ProductA/100/00003/01012025</option>
                                                <option value="PRODB">ProductB/100/00001/01012025</option>
                                                <option value="PRODB">ProductB/100/00002/01012025</option>
                                                <option value="PRODB">ProductB/100/00003/01012025</option>
                                                <option value="PRODC">ProductC/100/00001/01012025</option>
                                                <option value="PRODC">ProductC/100/00002/01012025</option>
                                                <option value="PRODC">ProductC/100/00003/01012025</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Material Selection for Backorder -->
                                    <div class="row mb-3" id="materialSelectionSection" style="display: none;">
                                        <div class="col-12">
                                            <label class="form-label">เลือกวัสดุประกอบ</label>
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <select class="form-select" id="materialSelect">
                                                        <option value="">เลือกวัสดุประกอบ</option>
                                                        <?php foreach ($materials as $material): ?>
                                                            <option value="<?= $material['product_code'] ?>" data-name="<?= $material['product_name'] ?>" data-unit="<?= $material['unit'] ?>" data-stock="<?= $material['stock'] ?>" data-packing="<?= $material['packing'] ?>">
                                                                <?= $material['product_code'] ?> - <?= $material['product_name'] ?> (คงเหลือ: <?= $material['stock'] ?>)
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="number" class="form-control" id="materialQuantity" placeholder="จำนวน" min="1">
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-success w-100" onclick="addMaterial()">
                                                        <i class="fas fa-plus"></i> เพิ่ม
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Selected Materials List -->
                                            <div class="mt-3" id="selectedMaterialsList" style="display: none;">
                                                <h6>วัสดุที่เลือก:</h6>
                                                <div id="materialItems"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Regular Material Selection for other types -->
                                    <div class="row mb-3" id="regularMaterialSection">
                                        <div class="col-md-12">
                                            <label class="form-label" id="materialLabel">รหัสสินค้า</label>
                                            <select class="form-select" id="productCode" required>
                                                <option value="">เลือกสินค้า</option>
                                                <?php foreach ($materials as $material): ?>
                                                    <option value="<?= $material['product_code'] ?>" data-name="<?= $material['product_name'] ?>" data-unit="<?= $material['unit'] ?>" data-stock="<?= $material['stock'] ?>">
                                                        <?= $material['product_code'] ?> - <?= $material['product_name'] ?> (คงเหลือ: <?= $material['stock'] ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Stock Issue Form -->
                                    <div id="stockIssueForm" style="display: none;">
                                        <div class="card border-primary mb-4">
                                            <div class="card-header bg-primary text-white">
                                                <h6 class="mb-0"><i class="fas fa-calculator me-2"></i>ข้อมูลการจ่ายออก</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold text-primary">
                                                            <i class="fas fa-arrow-up me-1"></i>จำนวนจ่ายออก
                                                        </label>
                                                        <input type="number" class="form-control form-control-lg border-primary shadow-sm" id="quantity" min="1" required placeholder="ระบุจำนวน">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold text-info">
                                                            <i class="fas fa-boxes me-1"></i>สต็อกคงเหลือ
                                                        </label>
                                                        <input type="text" class="form-control form-control-lg bg-light border-info shadow-sm" id="currentStock" readonly>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold">
                                                            <i class="fas fa-calculator me-1"></i>สต็อกหลังจ่าย
                                                        </label>
                                                        <input type="text" class="form-control form-control-lg bg-light shadow-sm" id="stockAfter" readonly>
                                                    </div>
                                                </div>
                                                
                                                <!-- Stock Status Visual -->
                                                <div class="row mt-4" id="stockStatusCard" style="display: none;">
                                                    <div class="col-12">
                                                        <div class="alert alert-light border-0 shadow-sm">
                                                            <div class="row text-center g-3">
                                                                <div class="col-4">
                                                                    <div class="p-3 rounded-3 bg-primary bg-opacity-10 border border-primary border-opacity-25">
                                                                        <i class="fas fa-arrow-up text-primary fa-2x mb-2"></i>
                                                                        <div class="h4 fw-bold text-primary mb-1" id="displayQuantity">0</div>
                                                                        <small class="text-muted">จ่ายออก</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-4">
                                                                    <div class="p-3 rounded-3 bg-info bg-opacity-10 border border-info border-opacity-25">
                                                                        <i class="fas fa-boxes text-info fa-2x mb-2"></i>
                                                                        <div class="h4 fw-bold text-info mb-1" id="displayCurrent">0</div>
                                                                        <small class="text-muted">คงเหลือ</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-4">
                                                                    <div class="p-3 rounded-3" id="displayAfterContainer">
                                                                        <i class="fas fa-calculator fa-2x mb-2" id="displayAfterIcon"></i>
                                                                        <div class="h4 fw-bold mb-1" id="displayAfter">0</div>
                                                                        <small class="text-muted">หลังจ่าย</small>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Other Issue Form -->
                                    <div id="otherIssueForm">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">จำนวนจ่ายออก</label>
                                                <input type="number" class="form-control" id="quantityOther" min="1" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">สต็อกคงเหลือ</label>
                                                <input type="text" class="form-control" id="currentStockOther" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    


                                    <div class="mb-3">
                                        <label class="form-label">หมายเหตุ</label>
                                        <textarea class="form-control" id="remark" rows="2"></textarea>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-success" onclick="showConfirmModal()">
                                            <i class="fas fa-save me-1"></i>บันทึกจ่ายออก
                                        </button>
                                        <button type="reset" class="btn btn-secondary">
                                            <i class="fas fa-undo me-1"></i>ล้างข้อมูล
                                        </button>
                                    </div>

                                    <input type="hidden" id="productName">
                                    <input type="hidden" id="unit">
                                </form>
                            </div>

                            <!-- Summary Section -->
                            <div class="col-lg-4">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>สรุปวันนี้</h6>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="row text-center mb-3">
                                            <div class="col-4">
                                                <div class="bg-secondary text-white p-2 rounded">
                                                    <h6 class="mb-0">12</h6>
                                                    <small>รายการ</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="bg-warning text-white p-2 rounded">
                                                    <h6 class="mb-0">890</h6>
                                                    <small>ชิ้น</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="bg-info text-white p-2 rounded">
                                                    <h6 class="mb-0">6</h6>
                                                    <small>สินค้า</small>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="mb-2">รายการล่าสุด</h6>
                                        <div class="small">
                                            <div class="d-flex justify-content-between mb-1 p-1 bg-white rounded" style="cursor: pointer;" onclick="showIssueDetail('PC001')">
                                                <span>PC001</span>
                                                <span class="text-danger">-50</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1 p-1 bg-white rounded" style="cursor: pointer;" onclick="showIssueDetail('PC003')">
                                                <span>PC003</span>
                                                <span class="text-danger">-25</span>
                                            </div>
                                            <div class="d-flex justify-content-between p-1 bg-white rounded" style="cursor: pointer;" onclick="showIssueDetail('PC004')">
                                                <span>PC004</span>
                                                <span class="text-danger">-100</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirm Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>ยืนยันการจ่ายออก
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>เลขที่จ่ายออก:</strong><br>
                            <span id="confirmIssueNo"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>ประเภทการจ่าย:</strong><br>
                            <span id="confirmIssueType"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>รหัสสินค้า:</strong><br>
                            <span id="confirmProductCode"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>ชื่อสินค้า:</strong><br>
                            <span id="confirmProductName"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>จำนวนจ่ายออก:</strong><br>
                            <span id="confirmQuantity"></span> <span id="confirmUnit"></span>
                        </div>
                        <div class="col-md-4">
                            <strong>สต็อกปัจจุบัน:</strong><br>
                            <span id="confirmCurrentStock"></span>
                        </div>
                        <div class="col-md-4">
                            <strong>สต็อกหลังจ่าย:</strong><br>
                            <span id="confirmAfterStock" class="fw-bold"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <strong>หมายเหตุ:</strong><br>
                            <span id="confirmRemark"></span>
                        </div>
                    </div>

                    <hr>
                    <h6><i class="fas fa-list me-2"></i>รายละเอียดการหักสต็อก (FIFO)</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>เลขที่รับเข้า</th>
                                    <th>วันที่รับ</th>
                                    <th>คงเหลือ</th>
                                    <th>จ่ายออก</th>
                                    <th>คงเหลือใหม่</th>
                                </tr>
                            </thead>
                            <tbody id="fifoDetailsTable">
                                <!-- FIFO details will be populated here -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" onclick="confirmSave()">
                        <i class="fas fa-check me-1"></i>ยืนยันจ่ายออก
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Issue Detail Modal -->
    <div class="modal fade" id="issueDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="issueModalTitle">รายละเอียดการจ่ายออก</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="issueModalBody">
                    <!-- Details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-check-circle me-2"></i>บันทึกสำเร็จ
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                    <h4>บันทึกการจ่ายออกสำเร็จ!</h4>
                    <p class="text-muted">ข้อมูลการจ่ายออกสินค้าได้รับการบันทึกเรียบร้อยแล้ว</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">ตกลง</button>
                </div>
            </div>
        </div>
    </div>

    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        .issue-type-card {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .issue-type-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .issue-type-card.selected {
            background-color: #f8f9fa;
            border-width: 2px;
        }
    </style>

    <script>
        let selectedIssueType = '';
        let selectedMaterials = [];

        // Product BOM (Bill of Materials)
        const productBOM = {
            'PRODA': [{
                    code: 'PC001',
                    name: 'สกรู M6x20',
                    qty: 160,
                    unit: 'PCS',
                    stock: 850,
                    packing: 120
                },
                {
                    code: 'PC002',
                    name: 'แผ่นเหล็ก 2mm',
                    qty: 100,
                    unit: 'PCS',
                    stock: 45,
                    packing: 50
                },
                {
                    code: 'PC003',
                    name: 'น็อต M8x30',
                    qty: 100,
                    unit: 'PCS',
                    stock: 120,
                    packing: 100
                }
            ],
            'PRODB': [{
                    code: 'PC004',
                    name: 'สกรู M8x25',
                    qty: 100,
                    unit: 'PCS',
                    stock: 300,
                    packing: 150
                },
                {
                    code: 'PC005',
                    name: 'แผ่นอลูมิเนียม 3mm',
                    qty: 100,
                    unit: 'PCS',
                    stock: 25,
                    packing: 25
                },
                {
                    code: 'PC006',
                    name: 'แผ่นอลูมิเนียม 5mm',
                    qty: 100,
                    unit: 'PCS',
                    stock: 80,
                    packing: 40
                }
            ],
            'PRODC': [{
                    code: 'PC002',
                    name: 'แผ่นเหล็ก 2mm',
                    qty: 100,
                    unit: 'PCS',
                    stock: 45,
                    packing: 50
                },
                {
                    code: 'PC004',
                    name: 'สกรู M8x25',
                    qty: 100,
                    unit: 'PCS',
                    stock: 300,
                    packing: 150
                },
                {
                    code: 'PC007',
                    name: 'น็อต M10x40',
                    qty: 100,
                    unit: 'PCS',
                    stock: 200,
                    packing: 80
                }
            ]
        };

        // Sample material transaction details for FIFO calculation
        const materialTransactionDetails = {
            'PC001': [{
                    receive_no: 'RCV20240110001',
                    receive_date: '2024-01-10',
                    remaining_qty: 200
                },
                {
                    receive_no: 'RCV20240112001',
                    receive_date: '2024-01-12',
                    remaining_qty: 350
                },
                {
                    receive_no: 'RCV20240114001',
                    receive_date: '2024-01-14',
                    remaining_qty: 300
                }
            ],
            'PC002': [{
                receive_no: 'RCV20240111001',
                receive_date: '2024-01-11',
                remaining_qty: 45
            }],
            'PC003': [{
                    receive_no: 'RCV20240109001',
                    receive_date: '2024-01-09',
                    remaining_qty: 50
                },
                {
                    receive_no: 'RCV20240113001',
                    receive_date: '2024-01-13',
                    remaining_qty: 70
                }
            ],
            'PC004': [{
                    receive_no: 'RCV20240108001',
                    receive_date: '2024-01-08',
                    remaining_qty: 150
                },
                {
                    receive_no: 'RCV20240115001',
                    receive_date: '2024-01-15',
                    remaining_qty: 150
                }
            ],
            'PC005': [{
                receive_no: 'RCV20240107001',
                receive_date: '2024-01-07',
                remaining_qty: 25
            }]
        };

        function calculateFIFO(productCode, issueQuantity) {
            const details = materialTransactionDetails[productCode] || [];
            const fifoDetails = [];
            let remainingToIssue = issueQuantity;

            // Sort by receive date (FIFO)
            const sortedDetails = details.sort((a, b) => new Date(a.receive_date) - new Date(b.receive_date));

            for (const detail of sortedDetails) {
                if (remainingToIssue <= 0) break;

                const issueFromThisBatch = Math.min(remainingToIssue, detail.remaining_qty);
                const newRemaining = detail.remaining_qty - issueFromThisBatch;

                fifoDetails.push({
                    receive_no: detail.receive_no,
                    receive_date: detail.receive_date,
                    current_remaining: detail.remaining_qty,
                    issue_qty: issueFromThisBatch,
                    new_remaining: newRemaining
                });

                remainingToIssue -= issueFromThisBatch;
            }

            return fifoDetails;
        }

        function selectIssueType(type) {
            selectedIssueType = type;
            document.getElementById('issueType').value = type;

            // Reset form values
            document.getElementById('issueForm').reset();
            document.getElementById('productName').value = '';
            document.getElementById('unit').value = '';
            document.getElementById('currentStock').value = '';
            document.getElementById('issueType').value = type;

            // Update title, colors and show form
            let title = '';
            const formHeader = document.getElementById('formHeader');
            const saveButton = document.querySelector('button[onclick="showConfirmModal()"]');

            switch (type) {
                case 'stock':
                    title = 'จ่ายออกแบบตัดสต็อก';
                    formHeader.className = 'card-header d-flex justify-content-between align-items-center bg-primary text-white';
                    saveButton.className = 'btn btn-primary';
                    document.getElementById('materialSelectionSection').style.display = 'none';
                    document.getElementById('regularMaterialSection').style.display = 'block';
                    document.getElementById('stockIssueForm').style.display = 'block';
                    document.getElementById('otherIssueForm').style.display = 'none';
                    break;
                case 'backorder':
                    title = 'จ่ายออกแบบ Backorder';
                    formHeader.className = 'card-header d-flex justify-content-between align-items-center bg-warning text-dark';
                    saveButton.className = 'btn btn-warning';
                    document.getElementById('productSelection').style.display = 'block';
                    document.getElementById('materialSelectionSection').style.display = 'block';
                    document.getElementById('regularMaterialSection').style.display = 'none';
                    document.getElementById('stockIssueForm').style.display = 'none';
                    document.getElementById('otherIssueForm').style.display = 'none';
                    selectedMaterials = [];
                    // Initialize Select2
                    setTimeout(() => {
                        $('#productSelect').select2({
                            theme: 'bootstrap-5',
                            placeholder: 'เลือกผลิตภัณฑ์'
                        });
                        $('#materialSelect').select2({
                            theme: 'bootstrap-5',
                            placeholder: 'เลือกวัสดุประกอบ'
                        });
                    }, 100);
                    break;
                case 'production':
                    title = 'สั่งผลิตสินค้า';
                    formHeader.className = 'card-header d-flex justify-content-between align-items-center bg-success text-white';
                    saveButton.className = 'btn btn-success';
                    document.getElementById('productSelection').style.display = 'block';
                    document.getElementById('materialSelectionSection').style.display = 'block';
                    document.getElementById('regularMaterialSection').style.display = 'none';
                    document.getElementById('stockIssueForm').style.display = 'none';
                    document.getElementById('otherIssueForm').style.display = 'none';
                    selectedMaterials = [];
                    // Initialize Select2
                    setTimeout(() => {
                        $('#productSelect').select2({
                            theme: 'bootstrap-5',
                            placeholder: 'เลือกผลิตภัณฑ์'
                        });
                        $('#materialSelect').select2({
                            theme: 'bootstrap-5',
                            placeholder: 'เลือกวัสดุประกอบ'
                        });
                    }, 100);
                    break;
            }

            document.getElementById('issueTypeTitle').textContent = title;
            document.getElementById('issueFormSection').style.display = 'block';

            // Scroll to form
            document.getElementById('issueFormSection').scrollIntoView({
                behavior: 'smooth'
            });
        }

        function resetIssueType() {
            selectedIssueType = '';
            document.getElementById('issueFormSection').style.display = 'none';
            document.getElementById('issueForm').reset();
            document.getElementById('productName').value = '';
            document.getElementById('unit').value = '';
            document.getElementById('currentStock').value = '';
        }

        // Product selection handler (for backorder and production)
        $(document).on('change', '#productSelect', function() {
            const productCode = $(this).val();
            const materialSelect = $('#materialSelect');

            // Clear and populate material options based on selected product
            materialSelect.empty().append('<option value="">เลือกวัสดุประกอบ</option>');

            if (productCode && productBOM[productCode]) {
                // For production type, auto-add all materials
                if (selectedIssueType === 'production') {
                    selectedMaterials = [];
                    productBOM[productCode].forEach((material) => {
                        selectedMaterials.push({
                            code: material.code,
                            name: material.name,
                            unit: material.unit,
                            stock: material.stock,
                            quantity: material.qty,
                            packing: material.packing
                        });
                    });
                    updateSelectedMaterialsDisplay();
                } else {
                    // For backorder type, populate dropdown
                    productBOM[productCode].forEach((material, index) => {
                        // Check if this material code is already selected
                        const isSelected = selectedMaterials.some(selected => selected.code === material.code);
                        if (!isSelected) {
                            materialSelect.append(`<option value="${material.code}" data-code="${material.code}" data-name="${material.name}" data-unit="${material.unit}" data-stock="${material.stock}" data-packing="${material.packing}" data-qty="${material.qty}">${material.code} - ${material.name} (คงเหลือ: ${material.stock})</option>`);
                        }
                    });
                }
            }

            // Clear material quantity input
            document.getElementById('materialQuantity').value = '';
        });

        function addMaterial() {
            const materialSelect = document.getElementById('materialSelect');
            const quantityInput = document.getElementById('materialQuantity');

            if (!materialSelect.value || !quantityInput.value) {
                Swal.fire({
                    icon: 'warning',
                    title: 'ข้อมูลไม่ครบถ้วน',
                    text: 'กรุณาเลือกวัสดุและระบุจำนวน'
                });
                return;
            }

            const selectedOption = materialSelect.options[materialSelect.selectedIndex];
            const requestedQuantity = parseInt(quantityInput.value);
            const availableStock = parseInt(selectedOption.dataset.stock);

            // Check if requested quantity exceeds available stock
            if (requestedQuantity > availableStock) {
                Swal.fire({
                    icon: 'error',
                    title: 'สต็อกไม่เพียงพอ',
                    html: `จำนวนที่ต้องการ: <strong>${requestedQuantity.toLocaleString()}</strong><br>สต็อกคงเหลือ: <strong>${availableStock.toLocaleString()}</strong>`,
                    confirmButtonText: 'ตกลง'
                });
                return;
            }

            const material = {
                code: materialSelect.value,
                name: selectedOption.dataset.name,
                unit: selectedOption.dataset.unit,
                stock: availableStock,
                quantity: requestedQuantity,
                packing: parseInt(selectedOption.dataset.packing)
            };

            // Add to selected materials
            selectedMaterials.push(material);

            // Remove from dropdown
            selectedOption.remove();

            // Clear inputs
            materialSelect.value = '';
            quantityInput.value = '';

            // Update display
            updateSelectedMaterialsDisplay();
        }

        function removeMaterial(code) {
            // Don't allow removal for production type
            if (selectedIssueType === 'production') {
                return;
            }
            
            // Remove from selected materials
            selectedMaterials = selectedMaterials.filter(material => material.code !== code);

            // Re-populate dropdown
            const productCode = document.getElementById('productSelect').value;
            if (productCode) {
                $('#productSelect').trigger('change');
            }

            // Update display
            updateSelectedMaterialsDisplay();
        }

        function updateMaterialQuantity(code, newQuantity) {
            const quantity = parseInt(newQuantity);
            const material = selectedMaterials.find(m => m.code === code);

            if (!material) return;

            if (quantity > material.stock) {
                Swal.fire({
                    icon: 'error',
                    title: 'สต็อกไม่เพียงพอ',
                    html: `จำนวนที่ต้องการ: <strong>${quantity.toLocaleString()}</strong><br>สต็อกคงเหลือ: <strong>${material.stock.toLocaleString()}</strong>`,
                    confirmButtonText: 'ตกลง'
                });
                updateSelectedMaterialsDisplay();
                return;
            }

            material.quantity = quantity;
            updateSelectedMaterialsDisplay();
        }

        function updateSelectedMaterialsDisplay() {
            const container = document.getElementById('materialItems');
            const listContainer = document.getElementById('selectedMaterialsList');

            if (selectedMaterials.length === 0) {
                listContainer.style.display = 'none';
                return;
            }

            listContainer.style.display = 'block';
            container.innerHTML = '';

            selectedMaterials.forEach(material => {
                const item = document.createElement('div');
                item.className = 'card mb-2';
                
                // For production type, make quantity read-only
                const quantityInput = selectedIssueType === 'production' 
                    ? `<input type="number" class="form-control form-control-sm" value="${material.quantity}" readonly>`
                    : `<input type="number" class="form-control form-control-sm" value="${material.quantity}" min="1" max="${material.stock}" onchange="updateMaterialQuantity('${material.code}', this.value)">`;
                
                // For production type, hide remove button
                const removeButton = selectedIssueType === 'production' 
                    ? ''
                    : `<button type="button" class="btn btn-danger btn-sm" onclick="removeMaterial('${material.code}')">
                        <i class="fas fa-times"></i>
                       </button>`;
                
                item.innerHTML = `
                    <div class="card-body p-2">
                        <div class="row align-items-center">
                            <div class="col-md-5">
                                <strong>${material.code}</strong><br>
                                <small class="text-muted">${material.name}</small>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">จำนวน:</small><br>
                                ${quantityInput}
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">คงเหลือ:</small><br>
                                <span class="text-info">${(material.stock - material.quantity).toLocaleString()}</span>
                            </div>
                            <div class="col-md-1 text-end">
                                ${removeButton}
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(item);
            });
        }

        // Material selection handler
        $(document).on('change', '#productCode', function() {
            const selectedOption = this.options[this.selectedIndex];
            document.getElementById('productName').value = selectedOption.dataset.name || '';
            document.getElementById('unit').value = selectedOption.dataset.unit || '';
            document.getElementById('currentStock').value = selectedOption.dataset.stock || '';
            
            // Calculate stock after for stock type
            if (selectedIssueType === 'stock') {
                calculateStockAfter();
            }

            // Auto-fill quantity for backorder based on BOM
            if (selectedIssueType === 'backorder' && selectedOption.dataset.qty) {
                document.getElementById('quantity').value = selectedOption.dataset.qty;
            }
        });
        
        // Quantity change handler for stock type
        $(document).on('input', '#quantity', function() {
            if (selectedIssueType === 'stock') {
                calculateStockAfter();
            }
        });
        
        function calculateStockAfter() {
            const currentStock = parseInt(document.getElementById('currentStock').value) || 0;
            const quantity = parseInt(document.getElementById('quantity').value) || 0;
            const afterStock = currentStock - quantity;
            
            const stockAfterElement = document.getElementById('stockAfter');
            stockAfterElement.value = afterStock.toLocaleString();
            
            // Update visual display
            document.getElementById('displayQuantity').textContent = quantity.toLocaleString();
            document.getElementById('displayCurrent').textContent = currentStock.toLocaleString();
            document.getElementById('displayAfter').textContent = afterStock.toLocaleString();
            
            const displayContainer = document.getElementById('displayAfterContainer');
            const displayIcon = document.getElementById('displayAfterIcon');
            
            // Color coding for input and visual display
            if (afterStock < 0) {
                stockAfterElement.className = 'form-control form-control-lg bg-light shadow-sm text-danger fw-bold';
                displayContainer.className = 'p-3 rounded-3 bg-danger bg-opacity-10 border border-danger border-opacity-25';
                displayIcon.className = 'fas fa-exclamation-triangle text-danger fa-2x mb-2';
                document.getElementById('displayAfter').className = 'h4 fw-bold text-danger mb-1';
            } else if (afterStock < 50) {
                stockAfterElement.className = 'form-control form-control-lg bg-light shadow-sm text-warning fw-bold';
                displayContainer.className = 'p-3 rounded-3 bg-warning bg-opacity-10 border border-warning border-opacity-25';
                displayIcon.className = 'fas fa-exclamation-circle text-warning fa-2x mb-2';
                document.getElementById('displayAfter').className = 'h4 fw-bold text-warning mb-1';
            } else {
                stockAfterElement.className = 'form-control form-control-lg bg-light shadow-sm text-success fw-bold';
                displayContainer.className = 'p-3 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25';
                displayIcon.className = 'fas fa-check-circle text-success fa-2x mb-2';
                document.getElementById('displayAfter').className = 'h4 fw-bold text-success mb-1';
            }
            
            // Show visual display when there's data
            if (quantity > 0 || currentStock > 0) {
                document.getElementById('stockStatusCard').style.display = 'block';
            } else {
                document.getElementById('stockStatusCard').style.display = 'none';
            }
        }

        function showConfirmModal() {
            // Special handling for backorder and production types
            if (selectedIssueType === 'backorder' || selectedIssueType === 'production') {
                if (selectedMaterials.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'ไม่มีวัสดุที่เลือก',
                        text: 'กรุณาเลือกวัสดุอย่างน้อย 1 รายการ'
                    });
                    return;
                }
                
                // Check for negative stock in production type
                if (selectedIssueType === 'production') {
                    const negativeStockItems = [];
                    selectedMaterials.forEach(material => {
                        const afterStock = material.stock - material.quantity;
                        if (afterStock < 0) {
                            negativeStockItems.push({
                                code: material.code,
                                name: material.name,
                                stock: material.stock,
                                quantity: material.quantity,
                                afterStock: afterStock
                            });
                        }
                    });
                    
                    if (negativeStockItems.length > 0) {
                        let errorMessage = 'มีวัสดุที่สต็อกไม่เพียงพอ:<br><br>';
                        negativeStockItems.forEach(item => {
                            errorMessage += `<strong>${item.code}</strong> - ${item.name}<br>`;
                            errorMessage += `สต็อกปัจจุบัน: ${item.stock.toLocaleString()} | `;
                            errorMessage += `ต้องการ: ${item.quantity.toLocaleString()} | `;
                            errorMessage += `<span class="text-danger">คงเหลือ: ${item.afterStock.toLocaleString()}</span><br><br>`;
                        });
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'ไม่สามารถสั่งผลิตได้',
                            html: errorMessage,
                            confirmButtonText: 'ตกลง',
                            width: '600px'
                        });
                        return;
                    }
                }
                
                if (selectedIssueType === 'backorder') {
                    showBackorderDetailsPopup();
                } else {
                    showProductionDetailsPopup();
                }
                return;
            }

            // Special handling for stock type - check negative stock first
            if (selectedIssueType === 'stock') {
                const currentStock = parseInt(document.getElementById('currentStock').value) || 0;
                const quantity = parseInt(document.getElementById('quantity').value) || 0;
                const afterStock = currentStock - quantity;
                
                if (afterStock < 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'สต็อกไม่เพียงพอ',
                        html: `ไม่สามารถจ่ายออกได้เนื่องจากสต็อกจะติดลบ<br><br>
                               <strong>สต็อกปัจจุบัน:</strong> ${currentStock.toLocaleString()}<br>
                               <strong>จำนวนที่ต้องการจ่าย:</strong> ${quantity.toLocaleString()}<br>
                               <strong>สต็อกหลังจ่าย:</strong> <span class="text-danger">${afterStock.toLocaleString()}</span>`,
                        confirmButtonText: 'ตกลง'
                    });
                    return;
                }
                showStockDetailsPopup();
                return;
            }

            // Validate form for other types
            const form = document.getElementById('issueForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // Get form values for other types
            const issueNo = document.getElementById('issueNo').value;
            const productCode = document.getElementById('productCode').value;
            const productName = document.getElementById('productName').value;
            const quantity = parseInt(document.getElementById('quantity').value);
            const unit = document.getElementById('unit').value;
            const currentStock = parseInt(document.getElementById('currentStock').value);
            const remark = document.getElementById('remark').value || '-';

            // Calculate after stock
            const afterStock = currentStock - quantity;

            // Get issue type display name
            let issueTypeDisplay = '';
            switch (selectedIssueType) {
                case 'production':
                    issueTypeDisplay = 'สั่งผลิตสินค้า';
                    break;
            }

            // Populate confirm modal
            document.getElementById('confirmIssueNo').textContent = issueNo;
            document.getElementById('confirmIssueType').textContent = issueTypeDisplay;
            document.getElementById('confirmProductCode').textContent = productCode;
            document.getElementById('confirmProductName').textContent = productName;
            document.getElementById('confirmQuantity').textContent = quantity.toLocaleString();
            document.getElementById('confirmUnit').textContent = unit;
            document.getElementById('confirmCurrentStock').textContent = currentStock.toLocaleString();
            document.getElementById('confirmAfterStock').textContent = afterStock.toLocaleString();
            document.getElementById('confirmRemark').textContent = remark;

            // Color code after stock and show warning
            const afterStockElement = document.getElementById('confirmAfterStock');
            const confirmButton = document.querySelector('#confirmModal .btn-success');

            if (afterStock < 50) {
                afterStockElement.className = 'fw-bold text-warning';
            } else {
                afterStockElement.className = 'fw-bold text-success';
            }
            confirmButton.disabled = false;
            confirmButton.innerHTML = '<i class="fas fa-check me-1"></i>ยืนยันจ่ายออก';

            // Calculate and display FIFO details
            const fifoDetails = calculateFIFO(productCode, quantity);
            const fifoTableBody = document.getElementById('fifoDetailsTable');
            fifoTableBody.innerHTML = '';

            fifoDetails.forEach(detail => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><code>${detail.receive_no}</code></td>
                    <td>${new Date(detail.receive_date).toLocaleDateString('th-TH')}</td>
                    <td class="text-end">${detail.current_remaining.toLocaleString()}</td>
                    <td class="text-end text-danger">-${detail.issue_qty.toLocaleString()}</td>
                    <td class="text-end fw-bold ${detail.new_remaining === 0 ? 'text-warning' : 'text-success'}">${detail.new_remaining.toLocaleString()}</td>
                `;
                fifoTableBody.appendChild(row);
            });

            // Show confirm modal
            const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
            modal.show();
        }
        
        function showStockDetailsPopup() {
            const issueNo = document.getElementById('issueNo').value;
            const productCode = document.getElementById('productCode').value;
            const productName = document.getElementById('productName').value;
            const quantity = parseInt(document.getElementById('quantity').value);
            const unit = document.getElementById('unit').value;
            const remark = document.getElementById('remark').value || '-';
            
            // Get packing info from selected option
            const selectedOption = document.querySelector('#productCode option:checked');
            const packing = parseInt(selectedOption.dataset.packing);
            
            // Create materials table HTML
            let materialsTable = `
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>รหัสวัสดุ</th>
                                <th>ชื่อวัสดุ</th>
                                <th>รายการ</th>
                                <th>จำนวนจ่าย</th>
                                <th>หมายเหตุ</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            // Check if quantity exceeds packing size
            if (quantity > packing) {
                // Calculate packing breakdown
                const fullPacks = Math.floor(quantity / packing);
                const remainder = quantity % packing;
                
                // Show full packs
                for (let i = 1; i <= fullPacks; i++) {
                    materialsTable += `
                        <tr>
                            <td>${i === 1 ? productCode : ''}</td>
                            <td>${i === 1 ? productName : ''}</td>
                            <td>รายการ ${i}</td>
                            <td class="text-end">${packing.toLocaleString()} ${unit}</td>
                            <td><span class="badge bg-success">แพ็คเต็ม</span></td>
                        </tr>
                    `;
                }
                
                // Show remainder if any
                if (remainder > 0) {
                    materialsTable += `
                        <tr>
                            <td>${fullPacks === 0 ? productCode : ''}</td>
                            <td>${fullPacks === 0 ? productName : ''}</td>
                            <td>รายการ ${fullPacks + 1}</td>
                            <td class="text-end">${remainder.toLocaleString()} ${unit}</td>
                            <td><span class="badge bg-warning">แพ็คไม่เต็ม</span></td>
                        </tr>
                    `;
                }
            } else {
                // Single row for quantities within packing size
                materialsTable += `
                    <tr>
                        <td>${productCode}</td>
                        <td>${productName}</td>
                        <td>รายการ 1</td>
                        <td class="text-end">${quantity.toLocaleString()} ${unit}</td>
                        <td><span class="badge bg-info">ปกติ</span></td>
                    </tr>
                `;
            }
            
            materialsTable += '</tbody></table></div>';
            
            // Calculate summary
            let summaryText = '';
            if (quantity > packing) {
                const fullPacks = Math.floor(quantity / packing);
                const remainder = quantity % packing;
                summaryText += `<p><strong>${productCode}:</strong> ${fullPacks} กล่อง (กล่องละ ${packing} ชิ้น)`;
                if (remainder > 0) {
                    summaryText += ` + ${remainder} ชิ้น`;
                }
                summaryText += `</p>`;
            } else {
                summaryText += `<p><strong>${productCode}:</strong> ${quantity} ชิ้น (ไม่เต็มกล่อง)</p>`;
            }
            
            // Show SweetAlert popup with materials details
            Swal.fire({
                title: 'ยืนยันการจ่ายออก',
                html: `
                    <div class="text-start mb-3">
                        <p><strong>เลขที่จ่ายออก:</strong> ${issueNo}</p>
                        <p><strong>หมายเหตุ:</strong> ${remark}</p>
                        <hr>
                        <h6>สรุปการจ่าย:</h6>
                        ${summaryText}
                    </div>
                    ${materialsTable}
                `,
                width: '800px',
                showCancelButton: true,
                confirmButtonText: 'ยืนยันจ่ายออก',
                cancelButtonText: 'ยกเลิก',
                confirmButtonColor: '#007bff'
            }).then((result) => {
                if (result.isConfirmed) {
                    confirmSave();
                }
            });
        }
        
        function showProductionDetailsPopup() {
            const issueNo = document.getElementById('issueNo').value;
            const remark = document.getElementById('remark').value || '-';
            
            // Create materials table HTML
            let materialsTable = `
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>รหัสวัสดุ</th>
                                <th>ชื่อวัสดุ</th>
                                <th>รายการ</th>
                                <th>จำนวนจ่าย</th>
                                <th>หมายเหตุ</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            selectedMaterials.forEach(material => {
                // Check if quantity exceeds packing size
                if (material.quantity > material.packing) {
                    // Calculate packing breakdown
                    const fullPacks = Math.floor(material.quantity / material.packing);
                    const remainder = material.quantity % material.packing;
                    
                    // Show full packs
                    for (let i = 1; i <= fullPacks; i++) {
                        materialsTable += `
                            <tr>
                                <td>${i === 1 ? material.code : ''}</td>
                                <td>${i === 1 ? material.name : ''}</td>
                                <td>รายการ ${i}</td>
                                <td class="text-end">${material.packing.toLocaleString()} ${material.unit}</td>
                                <td><span class="badge bg-success">แพ็คเต็ม</span></td>
                            </tr>
                        `;
                    }
                    
                    // Show remainder if any
                    if (remainder > 0) {
                        materialsTable += `
                            <tr>
                                <td>${fullPacks === 0 ? material.code : ''}</td>
                                <td>${fullPacks === 0 ? material.name : ''}</td>
                                <td>รายการ ${fullPacks + 1}</td>
                                <td class="text-end">${remainder.toLocaleString()} ${material.unit}</td>
                                <td><span class="badge bg-warning">แพ็คไม่เต็ม</span></td>
                            </tr>
                        `;
                    }
                } else {
                    // Single row for quantities within packing size
                    materialsTable += `
                        <tr>
                            <td>${material.code}</td>
                            <td>${material.name}</td>
                            <td>รายการ 1</td>
                            <td class="text-end">${material.quantity.toLocaleString()} ${material.unit}</td>
                            <td><span class="badge bg-info">ปกติ</span></td>
                        </tr>
                    `;
                }
            });
            
            materialsTable += '</tbody></table></div>';
            
            // Calculate summary
            let summaryText = '';
            selectedMaterials.forEach(material => {
                if (material.quantity > material.packing) {
                    const fullPacks = Math.floor(material.quantity / material.packing);
                    const remainder = material.quantity % material.packing;
                    summaryText += `<p><strong>${material.code}:</strong> ${fullPacks} กล่อง (กล่องละ ${material.packing} ชิ้น)`;
                    if (remainder > 0) {
                        summaryText += ` + ${remainder} ชิ้น`;
                    }
                    summaryText += `</p>`;
                } else {
                    summaryText += `<p><strong>${material.code}:</strong> ${material.quantity} ชิ้น (ไม่เต็มกล่อง)</p>`;
                }
            });
            
            // Show SweetAlert popup with materials details
            Swal.fire({
                title: 'ยืนยันการจ่ายออก',
                html: `
                    <div class="text-start mb-3">
                        <p><strong>เลขที่จ่ายออก:</strong> ${issueNo}</p>
                        <p><strong>หมายเหตุ:</strong> ${remark}</p>
                        <hr>
                        <h6>สรุปการจ่าย:</h6>
                        ${summaryText}
                    </div>
                    ${materialsTable}
                `,
                width: '800px',
                showCancelButton: true,
                confirmButtonText: 'ยืนยันจ่ายออก',
                cancelButtonText: 'ยกเลิก',
                confirmButtonColor: '#28a745'
            }).then((result) => {
                if (result.isConfirmed) {
                    confirmSave();
                }
            });
        }
        
        function showBackorderDetailsPopup() {
            const issueNo = document.getElementById('issueNo').value;
            const remark = document.getElementById('remark').value || '-';
            
            // Create materials table HTML
            let materialsTable = `
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>รหัสวัสดุ</th>
                                <th>ชื่อวัสดุ</th>
                                <th>รายการ</th>
                                <th>จำนวนจ่าย</th>
                                <th>หมายเหตุ</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            selectedMaterials.forEach(material => {
                // Check if quantity exceeds packing size
                if (material.quantity > material.packing) {
                    // Calculate packing breakdown
                    const fullPacks = Math.floor(material.quantity / material.packing);
                    const remainder = material.quantity % material.packing;
                    
                    // Show full packs
                    for (let i = 1; i <= fullPacks; i++) {
                        materialsTable += `
                            <tr>
                                <td>${i === 1 ? material.code : ''}</td>
                                <td>${i === 1 ? material.name : ''}</td>
                                <td>รายการ ${i}</td>
                                <td class="text-end">${material.packing.toLocaleString()} ${material.unit}</td>
                                <td><span class="badge bg-success">แพ็คเต็ม</span></td>
                            </tr>
                        `;
                    }
                    
                    // Show remainder if any
                    if (remainder > 0) {
                        materialsTable += `
                            <tr>
                                <td>${fullPacks === 0 ? material.code : ''}</td>
                                <td>${fullPacks === 0 ? material.name : ''}</td>
                                <td>รายการ ${fullPacks + 1}</td>
                                <td class="text-end">${remainder.toLocaleString()} ${material.unit}</td>
                                <td><span class="badge bg-warning">แพ็คไม่เต็ม</span></td>
                            </tr>
                        `;
                    }
                } else {
                    // Single row for quantities within packing size
                    materialsTable += `
                        <tr>
                            <td>${material.code}</td>
                            <td>${material.name}</td>
                            <td>รายการ 1</td>
                            <td class="text-end">${material.quantity.toLocaleString()} ${material.unit}</td>
                            <td><span class="badge bg-info">ปกติ</span></td>
                        </tr>
                    `;
                }
            });
            
            materialsTable += '</tbody></table></div>';
            
            // Calculate summary
            let summaryText = '';
            selectedMaterials.forEach(material => {
                if (material.quantity > material.packing) {
                    const fullPacks = Math.floor(material.quantity / material.packing);
                    const remainder = material.quantity % material.packing;
                    summaryText += `<p><strong>${material.code}:</strong> ${fullPacks} กล่อง (กล่องละ ${material.packing} ชิ้น)`;
                    if (remainder > 0) {
                        summaryText += ` + ${remainder} ชิ้น`;
                    }
                    summaryText += `</p>`;
                } else {
                    summaryText += `<p><strong>${material.code}:</strong> ${material.quantity} ชิ้น (ไม่เต็มกล่อง)</p>`;
                }
            });
            
            // Show SweetAlert popup with materials details
            Swal.fire({
                title: 'ยืนยันการจ่ายออก',
                html: `
                    <div class="text-start mb-3">
                        <p><strong>เลขที่จ่ายออก:</strong> ${issueNo}</p>
                        <p><strong>หมายเหตุ:</strong> ${remark}</p>
                        <hr>
                        <h6>สรุปการจ่าย:</h6>
                        ${summaryText}
                    </div>
                    ${materialsTable}
                `,
                width: '800px',
                showCancelButton: true,
                confirmButtonText: 'ยืนยันจ่ายออก',
                cancelButtonText: 'ยกเลิก',
                confirmButtonColor: '#ffc107'
            }).then((result) => {
                if (result.isConfirmed) {
                    confirmSave();
                }
            });
        }

        // Issue detail data
        const issueDetails = {
            'PC001': [{
                    issue_no: 'ISS20240115001',
                    quantity: 50,
                    recipient: 'แผนกผลิต',
                    type: 'จ่ายออกแบบตัดสต็อก',
                    date: '2024-01-15'
                },
                {
                    issue_no: 'ISS20240115002',
                    quantity: 30,
                    recipient: 'แผนกซ่อมบำรุง',
                    type: 'จ่ายออกแบบตัดสต็อก',
                    date: '2024-01-15'
                }
            ],
            'PC003': [{
                issue_no: 'ISS20240115003',
                quantity: 25,
                recipient: 'แผนกประกอบ',
                type: 'จ่ายออกแบบ Backorder',
                date: '2024-01-15'
            }],
            'PC004': [{
                issue_no: 'ISS20240115004',
                quantity: 100,
                recipient: 'แผนกผลิต',
                type: 'สั่งผลิตสินค้า',
                date: '2024-01-15'
            }]
        };

        function showIssueDetail(productCode) {
            const modalTitle = document.getElementById('issueModalTitle');
            const modalBody = document.getElementById('issueModalBody');

            modalTitle.textContent = `รายละเอียดการจ่ายออก - ${productCode}`;

            const details = issueDetails[productCode] || [];

            if (details.length === 0) {
                modalBody.innerHTML = '<p class="text-center text-muted">ไม่พบรายละเอียดของรายการนี้</p>';
            } else {
                let html = `
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>เลขที่จ่ายออก</th>
                                    <th>จำนวน</th>
                                    <th>ผู้รับ/แผนก</th>
                                    <th>ประเภทการจ่าย</th>
                                    <th>วันที่</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                details.forEach(detail => {
                    let typeBadge = '';
                    if (detail.type === 'จ่ายออกแบบตัดสต็อก') {
                        typeBadge = '<span class="badge bg-primary">ตัดสต็อก</span>';
                    } else if (detail.type === 'จ่ายออกแบบ Backorder') {
                        typeBadge = '<span class="badge bg-warning">Backorder</span>';
                    } else {
                        typeBadge = '<span class="badge bg-success">สั่งผลิต</span>';
                    }

                    html += `
                        <tr>
                            <td><code>${detail.issue_no}</code></td>
                            <td>${detail.quantity.toLocaleString()}</td>
                            <td>${detail.recipient}</td>
                            <td>${typeBadge}</td>
                            <td>${new Date(detail.date).toLocaleDateString('th-TH')}</td>
                        </tr>
                    `;
                });

                html += '</tbody></table></div>';
                modalBody.innerHTML = html;
            }

            const modal = new bootstrap.Modal(document.getElementById('issueDetailModal'));
            modal.show();
        }

        function confirmSave() {
            // Hide confirm modal
            bootstrap.Modal.getInstance(document.getElementById('confirmModal')).hide();

            // Show success modal
            const modal = new bootstrap.Modal(document.getElementById('successModal'));
            modal.show();

            // Reset form after success modal is hidden
            modal._element.addEventListener('hidden.bs.modal', function() {
                resetIssueType();

                // Generate new issue number
                const now = new Date();
                const dateStr = now.getFullYear() +
                    String(now.getMonth() + 1).padStart(2, '0') +
                    String(now.getDate()).padStart(2, '0');
                const randomNum = String(Math.floor(Math.random() * 900) + 100);
                document.getElementById('issueNo').value = 'ISS' + dateStr + randomNum;
            });
        }
    </script>
</body>

</html>