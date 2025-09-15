<?php
session_start();
if (!isset($_SESSION['isLoggedIn']) || ($_SESSION['userRole'] !== 'pc' && $_SESSION['userRole'] !== 'admin')) {
    header('Location: ../login/login.php');
    exit;
}

// Sample materials for dropdown
$materials = [
    ['product_code' => 'PC001', 'product_name' => 'สกรู M6x20', 'unit' => 'PCS', 'packing' => 100],
    ['product_code' => 'PC002', 'product_name' => 'แผ่นเหล็ก 2mm', 'unit' => 'PCS', 'packing' => 10],
    ['product_code' => 'PC003', 'product_name' => 'น็อต M8x30', 'unit' => 'PCS', 'packing' => 50],
    ['product_code' => 'PC004', 'product_name' => 'สกรู M8x25', 'unit' => 'PCS', 'packing' => 200],
    ['product_code' => 'PC005', 'product_name' => 'แผ่นอลูมิเนียม 3mm', 'unit' => 'PCS', 'packing' => 5]
];

// Sample recent transactions from material_transactions_detail
$recent_transactions = [
    ['product_code' => 'PC001', 'product_name' => 'สกรู M6x20', 'qty_in_box' => 80, 'packing' => 100],
    ['product_code' => 'PC003', 'product_name' => 'น็อต M8x30', 'qty_in_box' => 25, 'packing' => 50],
    ['product_code' => 'PC005', 'product_name' => 'แผ่นอลูมิเนียม 3mm', 'qty_in_box' => 2, 'packing' => 5]
];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รับเข้าสินค้า - PC Dashboard</title>
    <link href="../lib/css/bootstrap.min.css" rel="stylesheet">
    <link href="../lib/fontawesome/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../components/navbar.php'; ?>

    <div class="container-fluid mt-4">
        <div class="row mb-4">
            <div class="col-12">
                <h2><i class="fas fa-arrow-down me-2"></i>รับเข้าสินค้า</h2>
                <p class="text-muted">บันทึกการรับเข้าสินค้าเข้าคลัง</p>
            </div>
        </div>

        <!-- Receive Form -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-plus-circle me-2"></i>ฟอร์มรับเข้าสินค้า</h5>
                    </div>
                    <div class="card-body">
                        <form id="receiveForm">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">เลขที่รับเข้า</label>
                                    <input type="text" class="form-control" id="receiveNo" value="RCV<?= date('Ymd') ?>001" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">วันที่รับเข้า</label>
                                    <input type="date" class="form-control" id="receiveDate" value="<?= date('Y-m-d') ?>" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">รหัสสินค้า</label>
                                    <select class="form-select" id="productCode" required>
                                        <option value="">เลือกสินค้า</option>
                                        <?php foreach ($materials as $material): ?>
                                        <option value="<?= $material['product_code'] ?>" data-name="<?= $material['product_name'] ?>" data-unit="<?= $material['unit'] ?>" data-packing="<?= $material['packing'] ?>">
                                            <?= $material['product_code'] ?> - <?= $material['product_name'] ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">ชื่อสินค้า</label>
                                    <input type="text" class="form-control" id="productName" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">จำนวนรับเข้า</label>
                                    <input type="number" class="form-control" id="quantity" min="1" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">หน่วย</label>
                                    <input type="text" class="form-control" id="unit" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">ผู้จัดจำหน่าย</label>
                                    <input type="text" class="form-control" id="supplier" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">หมายเหตุ</label>
                                <textarea class="form-control" id="remark" rows="3"></textarea>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-success" onclick="showConfirmModal()">
                                    <i class="fas fa-save me-1"></i>บันทึกรับเข้า
                                </button>
                                <button type="reset" class="btn btn-secondary">
                                    <i class="fas fa-undo me-1"></i>ล้างข้อมูล
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-info-circle me-2"></i>สรุปการรับเข้าวันนี้</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-12 mb-3">
                                <div class="bg-success text-white p-3 rounded">
                                    <h3 class="mb-0">15</h3>
                                    <small>รายการรับเข้า</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-info text-white p-2 rounded">
                                    <h5 class="mb-0">1,250</h5>
                                    <small>ชิ้น</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-warning text-white p-2 rounded">
                                    <h5 class="mb-0">8</h5>
                                    <small>รายการสินค้า</small>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h6>รายการล่าสุด</h6>
                        <div class="small">
                            <?php foreach ($recent_transactions as $index => $transaction): ?>
                            <?php $calculated_qty = $transaction['qty_in_box'] / $transaction['packing']; ?>
                            <div class="d-flex justify-content-between mb-1">
                                <span style="cursor: pointer;" onclick="showTransactionDetail('<?= $transaction['product_code'] ?>', <?= $index ?>)">
                                    <?= $transaction['product_code'] ?> - <?= $transaction['product_name'] ?>
                                </span>
                                <span class="text-success">+<?= number_format($calculated_qty, 2) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirm Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>ยืนยันการบันทึก
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>เลขที่รับเข้า:</strong><br>
                            <span id="confirmReceiveNo"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>วันที่รับเข้า:</strong><br>
                            <span id="confirmDate"></span>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <strong>รหัสสินค้า:</strong><br>
                            <span id="confirmProductCode"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>ชื่อสินค้า:</strong><br>
                            <span id="confirmProductName"></span>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-4">
                            <strong>จำนวนรับเข้า:</strong><br>
                            <span id="confirmQuantity"></span> <span id="confirmUnit"></span>
                        </div>
                        <div class="col-md-4">
                            <strong>จำนวนกล่อง:</strong><br>
                            <span id="confirmBoxes" class="text-primary fw-bold"></span> กล่อง
                        </div>
                        <div class="col-md-4">
                            <strong>ผู้จัดจำหน่าย:</strong><br>
                            <span id="confirmSupplier"></span>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <strong>หมายเหตุ:</strong><br>
                            <span id="confirmRemark"></span>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <strong>รายละเอียดการคำนวณ:</strong>
                            <div id="calculationDetails" class="mt-2"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" onclick="confirmSave()">
                        <i class="fas fa-check me-1"></i>ยืนยันบันทึก
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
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
                    <h4>บันทึกการรับเข้าสำเร็จ!</h4>
                    <p class="text-muted">ข้อมูลการรับเข้าสินค้าได้รับการบันทึกเรียบร้อยแล้ว</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">ตกลง</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Detail Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">รายละเอียดรายการ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalBody">
                    <!-- Details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                </div>
            </div>
        </div>
    </div>

    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    
    <script>
        // Product selection handler
        document.getElementById('productCode').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            document.getElementById('productName').value = selectedOption.dataset.name || '';
            document.getElementById('unit').value = selectedOption.dataset.unit || '';
        });

        // Transaction detail data
        const transactionDetails = {
            'PC001': [
                {line_no: 1, product_code: 'PC001', packing: 100, qty_in_box: 80, is_full_box: 0, box_code: 'BOX001-A', status: 'AVAILABLE'},
                {line_no: 2, product_code: 'PC001', packing: 100, qty_in_box: 100, is_full_box: 1, box_code: 'BOX001-B', status: 'AVAILABLE'}
            ],
            'PC003': [
                {line_no: 1, product_code: 'PC003', packing: 50, qty_in_box: 25, is_full_box: 0, box_code: 'BOX003-A', status: 'AVAILABLE'}
            ],
            'PC005': [
                {line_no: 1, product_code: 'PC005', packing: 5, qty_in_box: 2, is_full_box: 0, box_code: 'BOX005-A', status: 'AVAILABLE'}
            ]
        };

        function showTransactionDetail(productCode, index) {
            const modalTitle = document.getElementById('modalTitle');
            const modalBody = document.getElementById('modalBody');

            modalTitle.textContent = `รายละเอียดรายการ - ${productCode}`;

            const details = transactionDetails[productCode] || [];
            
            if (details.length === 0) {
                modalBody.innerHTML = '<p class="text-center text-muted">ไม่พบรายละเอียดของรายการนี้</p>';
            } else {
                let html = `
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>รหัสสินค้า</th>
                                    <th>บรรจุ</th>
                                    <th>จำนวนในกล่อง</th>
                                    <th>กล่องเต็ม</th>
                                    <th>รหัสกล่อง</th>
                                    <th>สถานะ</th>
                                    <th>QR Code</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                details.forEach((detail, detailIndex) => {
                    const statusBadge = detail.status === 'AVAILABLE' ? 
                        '<span class="badge bg-success">พร้อมใช้</span>' : 
                        '<span class="badge bg-danger">ใช้แล้ว</span>';
                    
                    const canvasId = `qr_${productCode}_${detailIndex}`;
                    
                    html += `
                        <tr>
                            <td>${detail.line_no}</td>
                            <td><span class="badge bg-secondary">${detail.product_code}</span></td>
                            <td>${detail.packing}</td>
                            <td>${detail.qty_in_box}</td>
                            <td>${detail.is_full_box ? '<i class="fas fa-check text-success"></i> ใช่' : '<i class="fas fa-times text-danger"></i> ไม่'}</td>
                            <td><code>${detail.box_code}</code></td>
                            <td>${statusBadge}</td>
                            <td class="text-center">
                                <canvas id="${canvasId}" width="80" height="80" style="border: 1px solid #ddd;"></canvas>
                            </td>
                        </tr>
                    `;
                });

                html += '</tbody></table></div>';
                modalBody.innerHTML = html;
                
                // Generate QR codes after DOM update
                setTimeout(() => {
                    details.forEach((detail, detailIndex) => {
                        const dateReceived = '2024-01-15';
                        const runNo = detail.box_code.split('-').pop();
                        const qrData = `${detail.product_code}/${detail.qty_in_box}/${runNo}/${dateReceived}`;
                        
                        const canvasId = `qr_${productCode}_${detailIndex}`;
                        const canvas = document.getElementById(canvasId);
                        
                        if (canvas) {
                            const ctx = canvas.getContext('2d');
                            ctx.fillStyle = '#000';
                            ctx.font = '8px Arial';
                            ctx.fillText(qrData, 5, 20);
                            ctx.fillText('(QR Data)', 5, 35);
                            
                            if (typeof QRCode !== 'undefined') {
                                QRCode.toCanvas(canvas, qrData, {
                                    width: 80,
                                    height: 80,
                                    margin: 1
                                }).catch(error => {
                                    console.log('QR generation failed, showing text instead');
                                });
                            }
                        }
                    });
                }, 500);
            }

            const modal = new bootstrap.Modal(document.getElementById('detailModal'));
            modal.show();
        }

        function showConfirmModal() {
            // Validate form first
            const form = document.getElementById('receiveForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // Get form values
            const receiveNo = document.getElementById('receiveNo').value;
            const receiveDate = document.getElementById('receiveDate').value;
            const productCode = document.getElementById('productCode').value;
            const productName = document.getElementById('productName').value;
            const quantity = parseInt(document.getElementById('quantity').value);
            const unit = document.getElementById('unit').value;
            const supplier = document.getElementById('supplier').value;
            const remark = document.getElementById('remark').value || '-';

            // Get packing info for calculation
            const selectedOption = document.getElementById('productCode').options[document.getElementById('productCode').selectedIndex];
            const packing = parseInt(selectedOption.dataset.packing || 1);
            const boxes = Math.ceil(quantity / packing);
            const remainingInLastBox = quantity % packing;
            const fullBoxes = Math.floor(quantity / packing);

            // Populate confirm modal
            document.getElementById('confirmReceiveNo').textContent = receiveNo;
            document.getElementById('confirmDate').textContent = new Date(receiveDate).toLocaleDateString('th-TH');
            document.getElementById('confirmProductCode').textContent = productCode;
            document.getElementById('confirmProductName').textContent = productName;
            document.getElementById('confirmQuantity').textContent = quantity.toLocaleString();
            document.getElementById('confirmUnit').textContent = unit;
            document.getElementById('confirmBoxes').textContent = boxes;
            document.getElementById('confirmSupplier').textContent = supplier;
            document.getElementById('confirmRemark').textContent = remark;

            // Generate calculation details
            let calculationHtml = `
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>ลำดับกล่อง</th>
                                <th>จำนวนในกล่อง</th>
                                <th>กล่องเต็ม</th>
                                <th>รหัสกล่อง</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            // Generate box details
            for (let i = 1; i <= boxes; i++) {
                let qtyInBox, isFull, boxCode;
                
                if (i <= fullBoxes) {
                    qtyInBox = packing;
                    isFull = true;
                    boxCode = `BOX${String(i).padStart(3, '0')}-${productCode}`;
                } else {
                    qtyInBox = remainingInLastBox;
                    isFull = false;
                    boxCode = `BOX${String(i).padStart(3, '0')}-${productCode}`;
                }

                calculationHtml += `
                    <tr>
                        <td>${i}</td>
                        <td>${qtyInBox}</td>
                        <td>${isFull ? '<span class="badge bg-success">ใช่</span>' : '<span class="badge bg-warning">ไม่</span>'}</td>
                        <td><code>${boxCode}</code></td>
                    </tr>
                `;
            }

            calculationHtml += `
                        </tbody>
                        <tfoot class="table-secondary">
                            <tr>
                                <th>รวม</th>
                                <th>${quantity.toLocaleString()}</th>
                                <th>${boxes} กล่อง</th>
                                <th>-</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            `;

            document.getElementById('calculationDetails').innerHTML = calculationHtml;

            // Show confirm modal
            const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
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
                document.getElementById('receiveForm').reset();
                document.getElementById('productName').value = '';
                document.getElementById('unit').value = '';
                
                // Generate new receive number
                const now = new Date();
                const dateStr = now.getFullYear() + 
                    String(now.getMonth() + 1).padStart(2, '0') + 
                    String(now.getDate()).padStart(2, '0');
                const randomNum = String(Math.floor(Math.random() * 900) + 100);
                document.getElementById('receiveNo').value = 'RCV' + dateStr + randomNum;
            });
        }
    </script>
</body>
</html>