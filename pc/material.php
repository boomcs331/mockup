<?php
session_start();
if (!isset($_SESSION['isLoggedIn']) || ($_SESSION['userRole'] !== 'pc' && $_SESSION['userRole'] !== 'admin')) {
    header('Location: ../login/login.php');
    exit;
}

// Sample data - 50 รายการ
$materials = [
    ['id' => 1, 'product_id' => 'PC001', 'product_name' => 'สกรู M6x20', 'packing' => 100, 'lr' => 'LH', 'supplier' => 'ABC Supply', 'min_stock' => 50, 'due' => 2, 'type' => 'pc', 'location_plan' => 'A-01-01', 'img' => 'screw_m6.jpg', 'active' => 1],
    ['id' => 2, 'product_id' => 'PC002', 'product_name' => 'แผ่นเหล็ก 2mm', 'packing' => 10, 'lr' => null, 'supplier' => 'Steel Co.', 'min_stock' => 20, 'due' => 3, 'type' => 'pc', 'location_plan' => 'B-02-01', 'img' => 'steel_2mm.jpg', 'active' => 1],
    ['id' => 3, 'product_id' => 'OF001', 'product_name' => 'ปากกาลูกลื่น', 'packing' => 12, 'lr' => null, 'supplier' => 'Office Plus', 'min_stock' => 30, 'due' => 2, 'type' => 'of', 'location_plan' => 'C-01-01', 'img' => 'pen.jpg', 'active' => 1],
    ['id' => 4, 'product_id' => 'OF_MAT001', 'product_name' => 'กระดาษ A4', 'packing' => 500, 'lr' => null, 'supplier' => 'Paper World', 'min_stock' => 10, 'due' => 5, 'type' => 'of_mat', 'location_plan' => 'D-01-01', 'img' => 'paper_a4.jpg', 'active' => 1],
    ['id' => 5, 'product_id' => 'PC003', 'product_name' => 'น็อต M8x30', 'packing' => 50, 'lr' => 'RH', 'supplier' => 'Hardware Store', 'min_stock' => 25, 'due' => 4, 'type' => 'pc', 'location_plan' => 'A-01-02', 'img' => 'bolt_m8.jpg', 'active' => 0],
    ['id' => 6, 'product_id' => 'PC004', 'product_name' => 'สกรู M8x25', 'packing' => 200, 'lr' => 'LH', 'supplier' => 'ABC Supply', 'min_stock' => 75, 'due' => 2, 'type' => 'pc', 'location_plan' => 'A-01-03', 'img' => null, 'active' => 1],
    ['id' => 7, 'product_id' => 'PC005', 'product_name' => 'แผ่นอลูมิเนียม 3mm', 'packing' => 5, 'lr' => null, 'supplier' => 'Metal Works', 'min_stock' => 15, 'due' => 3, 'type' => 'pc', 'location_plan' => 'B-02-02', 'img' => 'aluminum.jpg', 'active' => 1],
    ['id' => 8, 'product_id' => 'OF002', 'product_name' => 'ดินสอ HB', 'packing' => 24, 'lr' => null, 'supplier' => 'Office Plus', 'min_stock' => 50, 'due' => 2, 'type' => 'of', 'location_plan' => 'C-01-02', 'img' => null, 'active' => 1],
    ['id' => 9, 'product_id' => 'OF_MAT002', 'product_name' => 'ซองจดหมาย', 'packing' => 100, 'lr' => null, 'supplier' => 'Paper World', 'min_stock' => 20, 'due' => 4, 'type' => 'of_mat', 'location_plan' => 'D-01-02', 'img' => 'envelope.jpg', 'active' => 1],
    ['id' => 10, 'product_id' => 'PC006', 'product_name' => 'สายไฟ 2.5mm²', 'packing' => 100, 'lr' => null, 'supplier' => 'Electric Co.', 'min_stock' => 200, 'due' => 2, 'type' => 'pc', 'location_plan' => 'E-01-01', 'img' => 'wire.jpg', 'active' => 1],
    ['id' => 11, 'product_id' => 'PC007', 'product_name' => 'ท่อ PVC 4 นิ้ว', 'packing' => 6, 'lr' => null, 'supplier' => 'Pipe Supply', 'min_stock' => 30, 'due' => 3, 'type' => 'pc', 'location_plan' => 'F-01-01', 'img' => null, 'active' => 1],
    ['id' => 12, 'product_id' => 'OF003', 'product_name' => 'ยางลบ', 'packing' => 50, 'lr' => null, 'supplier' => 'Office Plus', 'min_stock' => 100, 'due' => 2, 'type' => 'of', 'location_plan' => 'C-01-03', 'img' => 'eraser.jpg', 'active' => 1],
    ['id' => 13, 'product_id' => 'OF_MAT003', 'product_name' => 'แฟ้มเอกสาร', 'packing' => 25, 'lr' => null, 'supplier' => 'File Master', 'min_stock' => 40, 'due' => 3, 'type' => 'of_mat', 'location_plan' => 'D-02-01', 'img' => null, 'active' => 1],
    ['id' => 14, 'product_id' => 'PC008', 'product_name' => 'สกรู M10x40', 'packing' => 75, 'lr' => 'RH', 'supplier' => 'Hardware Store', 'min_stock' => 40, 'due' => 4, 'type' => 'pc', 'location_plan' => 'A-02-01', 'img' => 'screw_m10.jpg', 'active' => 1],
    ['id' => 15, 'product_id' => 'PC009', 'product_name' => 'แผ่นทองเหลือง 1mm', 'packing' => 20, 'lr' => null, 'supplier' => 'Metal Works', 'min_stock' => 25, 'due' => 2, 'type' => 'pc', 'location_plan' => 'B-03-01', 'img' => null, 'active' => 0],
    ['id' => 16, 'product_id' => 'OF004', 'product_name' => 'ไม้บรรทัด 30cm', 'packing' => 20, 'lr' => null, 'supplier' => 'School Supply', 'min_stock' => 60, 'due' => 2, 'type' => 'of', 'location_plan' => 'C-02-01', 'img' => 'ruler.jpg', 'active' => 1],
    ['id' => 17, 'product_id' => 'OF_MAT004', 'product_name' => 'กาว UHU', 'packing' => 12, 'lr' => null, 'supplier' => 'Office Plus', 'min_stock' => 30, 'due' => 3, 'type' => 'of_mat', 'location_plan' => 'D-02-02', 'img' => 'glue.jpg', 'active' => 1],
    ['id' => 18, 'product_id' => 'PC010', 'product_name' => 'สายไฟ 4mm²', 'packing' => 50, 'lr' => null, 'supplier' => 'Electric Co.', 'min_stock' => 100, 'due' => 2, 'type' => 'pc', 'location_plan' => 'E-01-02', 'img' => null, 'active' => 1],
    ['id' => 19, 'product_id' => 'PC011', 'product_name' => 'ท่อเหล็ก 2 นิ้ว', 'packing' => 12, 'lr' => null, 'supplier' => 'Steel Co.', 'min_stock' => 20, 'due' => 4, 'type' => 'pc', 'location_plan' => 'B-04-01', 'img' => 'steel_pipe.jpg', 'active' => 1],
    ['id' => 20, 'product_id' => 'OF005', 'product_name' => 'คลิปหนีบกระดาษ', 'packing' => 100, 'lr' => null, 'supplier' => 'Office Plus', 'min_stock' => 200, 'due' => 2, 'type' => 'of', 'location_plan' => 'C-02-02', 'img' => null, 'active' => 1],
    ['id' => 21, 'product_id' => 'OF_MAT005', 'product_name' => 'สมุดบันทึก A5', 'packing' => 10, 'lr' => null, 'supplier' => 'Paper World', 'min_stock' => 25, 'due' => 3, 'type' => 'of_mat', 'location_plan' => 'D-03-01', 'img' => 'notebook.jpg', 'active' => 1],
    ['id' => 22, 'product_id' => 'PC012', 'product_name' => 'น็อต M12x50', 'packing' => 25, 'lr' => 'LH', 'supplier' => 'ABC Supply', 'min_stock' => 15, 'due' => 5, 'type' => 'pc', 'location_plan' => 'A-02-02', 'img' => null, 'active' => 1],
    ['id' => 23, 'product_id' => 'PC013', 'product_name' => 'แผ่นพลาสติก 5mm', 'packing' => 8, 'lr' => null, 'supplier' => 'Plastic World', 'min_stock' => 12, 'due' => 3, 'type' => 'pc', 'location_plan' => 'G-01-01', 'img' => 'plastic.jpg', 'active' => 1],
    ['id' => 24, 'product_id' => 'OF006', 'product_name' => 'ปากกาเมจิก', 'packing' => 6, 'lr' => null, 'supplier' => 'School Supply', 'min_stock' => 18, 'due' => 2, 'type' => 'of', 'location_plan' => 'C-02-03', 'img' => null, 'active' => 1],
    ['id' => 25, 'product_id' => 'OF_MAT006', 'product_name' => 'เทปใส', 'packing' => 24, 'lr' => null, 'supplier' => 'Office Plus', 'min_stock' => 50, 'due' => 2, 'type' => 'of_mat', 'location_plan' => 'D-03-02', 'img' => 'tape.jpg', 'active' => 1],
    ['id' => 26, 'product_id' => 'PC014', 'product_name' => 'สายไฟ 6mm²', 'packing' => 25, 'lr' => null, 'supplier' => 'Electric Co.', 'min_stock' => 50, 'due' => 4, 'type' => 'pc', 'location_plan' => 'E-02-01', 'img' => null, 'active' => 0],
    ['id' => 27, 'product_id' => 'PC015', 'product_name' => 'ท่อ PVC 6 นิ้ว', 'packing' => 4, 'lr' => null, 'supplier' => 'Pipe Supply', 'min_stock' => 16, 'due' => 3, 'type' => 'pc', 'location_plan' => 'F-01-02', 'img' => 'pvc_6.jpg', 'active' => 1],
    ['id' => 28, 'product_id' => 'OF007', 'product_name' => 'กบเหลา', 'packing' => 30, 'lr' => null, 'supplier' => 'School Supply', 'min_stock' => 90, 'due' => 2, 'type' => 'of', 'location_plan' => 'C-03-01', 'img' => null, 'active' => 1],
    ['id' => 29, 'product_id' => 'OF_MAT007', 'product_name' => 'กระดาษโน้ต', 'packing' => 200, 'lr' => null, 'supplier' => 'Paper World', 'min_stock' => 100, 'due' => 2, 'type' => 'of_mat', 'location_plan' => 'D-04-01', 'img' => 'sticky_note.jpg', 'active' => 1],
    ['id' => 30, 'product_id' => 'PC016', 'product_name' => 'สกรู M5x15', 'packing' => 500, 'lr' => 'RH', 'supplier' => 'Hardware Store', 'min_stock' => 250, 'due' => 2, 'type' => 'pc', 'location_plan' => 'A-03-01', 'img' => null, 'active' => 1],
    ['id' => 31, 'product_id' => 'PC017', 'product_name' => 'แผ่นไม้อัด 12mm', 'packing' => 3, 'lr' => null, 'supplier' => 'Wood Supply', 'min_stock' => 9, 'due' => 4, 'type' => 'pc', 'location_plan' => 'H-01-01', 'img' => 'plywood.jpg', 'active' => 1],
    ['id' => 32, 'product_id' => 'OF008', 'product_name' => 'ลวดเย็บกระดาษ', 'packing' => 5000, 'lr' => null, 'supplier' => 'Office Plus', 'min_stock' => 10000, 'due' => 2, 'type' => 'of', 'location_plan' => 'C-03-02', 'img' => null, 'active' => 1],
    ['id' => 33, 'product_id' => 'OF_MAT008', 'product_name' => 'ถุงพลาสติก A4', 'packing' => 100, 'lr' => null, 'supplier' => 'Plastic World', 'min_stock' => 200, 'due' => 3, 'type' => 'of_mat', 'location_plan' => 'D-04-02', 'img' => null, 'active' => 1],
    ['id' => 34, 'product_id' => 'PC018', 'product_name' => 'สายไฟ 10mm²', 'packing' => 10, 'lr' => null, 'supplier' => 'Electric Co.', 'min_stock' => 20, 'due' => 5, 'type' => 'pc', 'location_plan' => 'E-02-02', 'img' => 'wire_10mm.jpg', 'active' => 1],
    ['id' => 35, 'product_id' => 'PC019', 'product_name' => 'ท่อเหล็กกล่อง 1x2 นิ้ว', 'packing' => 6, 'lr' => null, 'supplier' => 'Steel Co.', 'min_stock' => 18, 'due' => 3, 'type' => 'pc', 'location_plan' => 'B-05-01', 'img' => null, 'active' => 1],
    ['id' => 36, 'product_id' => 'OF009', 'product_name' => 'เครื่องเย็บกระดาษ', 'packing' => 1, 'lr' => null, 'supplier' => 'Office Equipment', 'min_stock' => 3, 'due' => 2, 'type' => 'of', 'location_plan' => 'C-04-01', 'img' => 'stapler.jpg', 'active' => 1],
    ['id' => 37, 'product_id' => 'OF_MAT009', 'product_name' => 'กล่องเอกสาร', 'packing' => 5, 'lr' => null, 'supplier' => 'File Master', 'min_stock' => 15, 'due' => 4, 'type' => 'of_mat', 'location_plan' => 'D-05-01', 'img' => null, 'active' => 1],
    ['id' => 38, 'product_id' => 'PC020', 'product_name' => 'น็อต M6x25', 'packing' => 100, 'lr' => 'LH', 'supplier' => 'ABC Supply', 'min_stock' => 50, 'due' => 2, 'type' => 'pc', 'location_plan' => 'A-03-02', 'img' => null, 'active' => 0],
    ['id' => 39, 'product_id' => 'PC021', 'product_name' => 'แผ่นสแตนเลส 1.5mm', 'packing' => 15, 'lr' => null, 'supplier' => 'Metal Works', 'min_stock' => 30, 'due' => 3, 'type' => 'pc', 'location_plan' => 'B-05-02', 'img' => 'stainless.jpg', 'active' => 1],
    ['id' => 40, 'product_id' => 'OF010', 'product_name' => 'ปากกาไฮไลท์', 'packing' => 8, 'lr' => null, 'supplier' => 'School Supply', 'min_stock' => 24, 'due' => 2, 'type' => 'of', 'location_plan' => 'C-04-02', 'img' => null, 'active' => 1],
    ['id' => 41, 'product_id' => 'OF_MAT010', 'product_name' => 'ลวดเสียบเอกสาร', 'packing' => 50, 'lr' => null, 'supplier' => 'Office Plus', 'min_stock' => 100, 'due' => 2, 'type' => 'of_mat', 'location_plan' => 'D-05-02', 'img' => 'paper_clip.jpg', 'active' => 1],
    ['id' => 42, 'product_id' => 'PC022', 'product_name' => 'สายไฟ 16mm²', 'packing' => 5, 'lr' => null, 'supplier' => 'Electric Co.', 'min_stock' => 10, 'due' => 6, 'type' => 'pc', 'location_plan' => 'E-03-01', 'img' => null, 'active' => 1],
    ['id' => 43, 'product_id' => 'PC023', 'product_name' => 'ท่อ PVC 8 นิ้ว', 'packing' => 2, 'lr' => null, 'supplier' => 'Pipe Supply', 'min_stock' => 8, 'due' => 4, 'type' => 'pc', 'location_plan' => 'F-02-01', 'img' => 'pvc_8.jpg', 'active' => 1],
    ['id' => 44, 'product_id' => 'OF011', 'product_name' => 'กรรไกร', 'packing' => 1, 'lr' => null, 'supplier' => 'Office Equipment', 'min_stock' => 5, 'due' => 2, 'type' => 'of', 'location_plan' => 'C-05-01', 'img' => null, 'active' => 1],
    ['id' => 45, 'product_id' => 'OF_MAT011', 'product_name' => 'ป้ายชื่อ', 'packing' => 100, 'lr' => null, 'supplier' => 'Label Pro', 'min_stock' => 300, 'due' => 2, 'type' => 'of_mat', 'location_plan' => 'D-06-01', 'img' => 'name_tag.jpg', 'active' => 1],
    ['id' => 46, 'product_id' => 'PC024', 'product_name' => 'สกรู M4x12', 'packing' => 1000, 'lr' => 'RH', 'supplier' => 'Hardware Store', 'min_stock' => 500, 'due' => 2, 'type' => 'pc', 'location_plan' => 'A-04-01', 'img' => null, 'active' => 1],
    ['id' => 47, 'product_id' => 'PC025', 'product_name' => 'แผ่นไฟเบอร์กลาส 4mm', 'packing' => 6, 'lr' => null, 'supplier' => 'Composite Co.', 'min_stock' => 12, 'due' => 3, 'type' => 'pc', 'location_plan' => 'I-01-01', 'img' => 'fiberglass.jpg', 'active' => 1],
    ['id' => 48, 'product_id' => 'OF012', 'product_name' => 'เครื่องคิดเลข', 'packing' => 1, 'lr' => null, 'supplier' => 'Office Equipment', 'min_stock' => 2, 'due' => 3, 'type' => 'of', 'location_plan' => 'C-05-02', 'img' => null, 'active' => 1],
    ['id' => 49, 'product_id' => 'OF_MAT012', 'product_name' => 'แผ่นใสคลุมเอกสาร', 'packing' => 100, 'lr' => null, 'supplier' => 'Plastic World', 'min_stock' => 200, 'due' => 2, 'type' => 'of_mat', 'location_plan' => 'D-06-02', 'img' => null, 'active' => 1],
    ['id' => 50, 'product_id' => 'PC026', 'product_name' => 'สายไฟ 25mm²', 'packing' => 2, 'lr' => null, 'supplier' => 'Electric Co.', 'min_stock' => 4, 'due' => 8, 'type' => 'pc', 'location_plan' => 'E-03-02', 'img' => 'wire_25mm.jpg', 'active' => 1]
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการสินค้า - CCI</title>
    <link href="../lib/css/bootstrap.min.css" rel="stylesheet">
    <link href="../lib/fontawesome/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../components/navbar.php'; ?>
    
    <div class="container-fluid mt-4">
        <div class="row mb-4">
            <div class="col-12">
                <h2><i class="fas fa-boxes me-2"></i>รายการสินค้า</h2>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="row mb-4">
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="ค้นหาสินค้า..." id="searchInput">
            </div>
            <div class="col-md-3">
                <select class="form-select" id="typeFilter">
                    <option value="">ทุกประเภท</option>
                    <option value="pc">Piece</option>
                    <option value="of">Office</option>
                    <option value="of_mat">Office Material</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary" onclick="filterData()">
                    <i class="fas fa-search"></i> ค้นหา
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="card table-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 animated-table">
                        <thead class="table-dark sticky-top">
                            <tr>
                                <th class="sortable" onclick="sortTable('product_id')">
                                    <i class="fas fa-barcode me-2"></i>รหัสสินค้า 
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th class="sortable" onclick="sortTable('product_name')">
                                    <i class="fas fa-tag me-2"></i>ชื่อสินค้า
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th class="sortable" onclick="sortTable('packing')">
                                    <i class="fas fa-box me-2"></i>บรรจุ
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th><i class="fas fa-layer-group me-2"></i>ประเภท</th>
                                <th class="sortable" onclick="sortTable('supplier')">
                                    <i class="fas fa-truck me-2"></i>ผู้จัดจำหน่าย
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th class="sortable" onclick="sortTable('min_stock')">
                                    <i class="fas fa-chart-line me-2"></i>สต็อกขั้นต่ำ
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th><i class="fas fa-toggle-on me-2"></i>สถานะ</th>
                                <th class="text-center"><i class="fas fa-cogs me-2"></i>จัดการ</th>
                            </tr>
                        </thead>
                        <tbody id="materialTable">
                            <!-- Data will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
                
                <!-- Loading Spinner -->
                <div id="loadingSpinner" class="text-center p-4" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">กำลังโหลดข้อมูล...</p>
                </div>
                
                <!-- No Data Message -->
                <div id="noDataMessage" class="text-center p-5" style="display: none;">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">ไม่พบข้อมูล</h5>
                    <p class="text-muted">ลองค้นหาด้วยคำอื่น</p>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <!-- Pagination will be populated by JavaScript -->
            </ul>
        </nav>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">รายละเอียดสินค้า</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">รหัสสินค้า:</label>
                                <p id="detail-product-id"></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">ชื่อสินค้า:</label>
                                <p id="detail-product-name"></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">บรรจุ:</label>
                                <p id="detail-packing"></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">ซ้าย-ขวา:</label>
                                <p id="detail-lr"></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">ผู้จัดจำหน่าย:</label>
                                <p id="detail-supplier"></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">สต็อกขั้นต่ำ:</label>
                                <p id="detail-min-stock"></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">จำนวนคูณ:</label>
                                <p id="detail-due"></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">ประเภท:</label>
                                <p id="detail-type"></p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">ตำแหน่งจัดเก็บ:</label>
                                <p id="detail-location"></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">สถานะ:</label>
                                <p id="detail-status"></p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 text-center">
                            <div class="mb-3">
                                <label class="form-label fw-bold">รูปภาพ:</label><br>
                                <img id="detail-image" src="" alt="ไม่มีรูปภาพ" class="img-fluid" style="max-height: 200px; display: none;">
                                <p id="no-image" class="text-muted">ไม่มีรูปภาพ</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                </div>
            </div>
        </div>
    </div>

    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    
    <style>
    .table-card {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
    }
    
    .animated-table {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .animated-table thead th {
        background: #f8f9fa;
        color: #495057;
        font-weight: 600;
        padding: 12px 15px;
        border: none;
        border-bottom: 2px solid #dee2e6;
    }
    
    .sortable {
        cursor: pointer;
        user-select: none;
        transition: background-color 0.2s ease;
    }
    
    .sortable:hover {
        background: #e9ecef;
    }
    
    .sort-icon {
        float: right;
        margin-top: 2px;
        opacity: 0.5;
        color: #6c757d;
    }
    
    .sortable:hover .sort-icon {
        opacity: 0.8;
    }
    
    .animated-table tbody tr {
        transition: background-color 0.2s ease;
        animation: fadeInUp 0.3s ease forwards;
    }
    
    .animated-table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .animated-table tbody td {
        padding: 12px 15px;
        border-bottom: 1px solid #e9ecef;
        vertical-align: middle;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .badge {
        padding: 8px 12px;
        font-size: 0.85em;
        border-radius: 20px;
        font-weight: 500;
    }
    
    .btn-sm {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .table-responsive {
        border-radius: 15px;
    }
    
    .sticky-top {
        z-index: 10;
    }
    
    /* Row highlight animation */
    .table-row-highlight {
        animation: highlightRow 1s ease;
    }
    
    @keyframes highlightRow {
        0% { background: rgba(102, 126, 234, 0.3); }
        100% { background: transparent; }
    }
    </style>
    
    <script>
        const materials = <?= json_encode($materials) ?>;
        
        function showDetail(id) {
            const material = materials.find(m => m.id == id);
            if (material) {
                document.getElementById('detail-product-id').textContent = material.product_id;
                document.getElementById('detail-product-name').textContent = material.product_name;
                document.getElementById('detail-packing').textContent = material.packing.toLocaleString();
                document.getElementById('detail-lr').textContent = material.lr || '-';
                document.getElementById('detail-supplier').textContent = material.supplier;
                document.getElementById('detail-min-stock').textContent = material.min_stock.toLocaleString();
                document.getElementById('detail-due').textContent = material.due + 'x';
                
                let typeText = '';
                switch(material.type) {
                    case 'pc': typeText = 'Piece'; break;
                    case 'of': typeText = 'Office'; break;
                    case 'of_mat': typeText = 'Office Material'; break;
                }
                document.getElementById('detail-type').innerHTML = '<span class="badge bg-primary">' + typeText + '</span>';
                
                document.getElementById('detail-location').textContent = material.location_plan;
                
                const statusBadge = material.active ? 
                    '<span class="badge bg-success">ใช้งาน</span>' : 
                    '<span class="badge bg-danger">ไม่ใช้งาน</span>';
                document.getElementById('detail-status').innerHTML = statusBadge;
                
                // Handle image
                const imgElement = document.getElementById('detail-image');
                const noImageElement = document.getElementById('no-image');
                if (material.img) {
                    imgElement.src = '../images/' + material.img;
                    imgElement.style.display = 'block';
                    noImageElement.style.display = 'none';
                } else {
                    imgElement.style.display = 'none';
                    noImageElement.style.display = 'block';
                }
                
                const modal = new bootstrap.Modal(document.getElementById('detailModal'));
                modal.show();
            }
        }
        
        let currentPage = 1;
        const itemsPerPage = 10;
        let filteredMaterials = materials;
        
        let sortDirection = {};
        
        function displayMaterials(materialsToShow, page = 1) {
            const startIndex = (page - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedMaterials = materialsToShow.slice(startIndex, endIndex);
            
            const tbody = document.getElementById('materialTable');
            const noDataMessage = document.getElementById('noDataMessage');
            
            if (paginatedMaterials.length === 0) {
                tbody.innerHTML = '';
                noDataMessage.style.display = 'block';
                document.querySelector('.pagination').style.display = 'none';
                return;
            }
            
            noDataMessage.style.display = 'none';
            document.querySelector('.pagination').style.display = 'flex';
            
            // Show loading
            showLoading();
            
            setTimeout(() => {
                tbody.innerHTML = '';
                
                paginatedMaterials.forEach((item, index) => {
                    const typeText = item.type === 'pc' ? 'Piece' : item.type === 'of' ? 'Office' : 'Office Material';
                    const statusBadge = item.active ? 
                        '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>ใช้งาน</span>' : 
                        '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>ไม่ใช้งาน</span>';
                    
                    const row = document.createElement('tr');
                    row.style.animationDelay = `${index * 0.1}s`;
                    row.innerHTML = `
                        <td><strong class="text-primary">${item.product_id}</strong></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-2">
                                    <i class="fas fa-cube text-muted"></i>
                                </div>
                                <div>
                                    <strong>${item.product_name}</strong>
                                    ${item.lr ? `<br><small class="text-muted"><i class="fas fa-arrows-alt-h me-1"></i>${item.lr}</small>` : ''}
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-secondary">${item.packing.toLocaleString()}</span></td>
                        <td><span class="badge bg-primary"><i class="fas fa-layer-group me-1"></i>${typeText}</span></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-truck text-muted me-2"></i>
                                ${item.supplier}
                            </div>
                        </td>
                        <td>
                            <span class="badge ${item.min_stock < 50 ? 'bg-warning' : 'bg-info'}">
                                <i class="fas fa-chart-line me-1"></i>${item.min_stock.toLocaleString()}
                            </span>
                        </td>
                        <td>${statusBadge}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-info" onclick="showDetail(${item.id})" title="ดูรายละเอียด">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
                
                hideLoading();
                updatePagination(materialsToShow.length, page);
            }, 300);
        }
        
        function showLoading() {
            document.getElementById('loadingSpinner').style.display = 'block';
        }
        
        function hideLoading() {
            document.getElementById('loadingSpinner').style.display = 'none';
        }
        
        function sortTable(column) {
            const direction = sortDirection[column] === 'asc' ? 'desc' : 'asc';
            sortDirection[column] = direction;
            
            // Update sort icons
            document.querySelectorAll('.sort-icon').forEach(icon => {
                icon.className = 'fas fa-sort sort-icon';
            });
            
            const clickedIcon = event.target.closest('th').querySelector('.sort-icon');
            clickedIcon.className = `fas fa-sort-${direction === 'asc' ? 'up' : 'down'} sort-icon`;
            
            filteredMaterials.sort((a, b) => {
                let aVal = a[column];
                let bVal = b[column];
                
                if (typeof aVal === 'string') {
                    aVal = aVal.toLowerCase();
                    bVal = bVal.toLowerCase();
                }
                
                if (direction === 'asc') {
                    return aVal > bVal ? 1 : -1;
                } else {
                    return aVal < bVal ? 1 : -1;
                }
            });
            
            currentPage = 1;
            displayMaterials(filteredMaterials, currentPage);
        }
        
        function updatePagination(totalItems, currentPage) {
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const pagination = document.querySelector('.pagination');
            
            let paginationHTML = '';
            
            // Previous button
            paginationHTML += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="changePage(${currentPage - 1})">ก่อนหน้า</a>
            </li>`;
            
            // Page numbers
            for (let i = 1; i <= totalPages; i++) {
                if (i === currentPage) {
                    paginationHTML += `<li class="page-item active"><a class="page-link" href="#">${i}</a></li>`;
                } else {
                    paginationHTML += `<li class="page-item"><a class="page-link" href="#" onclick="changePage(${i})">${i}</a></li>`;
                }
            }
            
            // Next button
            paginationHTML += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="changePage(${currentPage + 1})">ถัดไป</a>
            </li>`;
            
            pagination.innerHTML = paginationHTML;
        }
        
        function changePage(page) {
            if (page < 1) return;
            const totalPages = Math.ceil(filteredMaterials.length / itemsPerPage);
            if (page > totalPages) return;
            
            currentPage = page;
            displayMaterials(filteredMaterials, currentPage);
        }
        
        function filterData() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            
            filteredMaterials = materials.filter(item => {
                const matchesSearch = item.product_name.toLowerCase().includes(searchTerm) || 
                                    item.product_id.toLowerCase().includes(searchTerm) ||
                                    item.supplier.toLowerCase().includes(searchTerm);
                // Only show 'pc' type materials
                const matchesType = item.type === 'pc';
                
                return matchesSearch && matchesType;
            });
            
            currentPage = 1;
            displayMaterials(filteredMaterials, currentPage);
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Filter to show only 'pc' type materials
            filteredMaterials = materials.filter(item => item.type === 'pc');
            displayMaterials(filteredMaterials, 1);
            
            // Set type filter to 'pc' and disable it
            document.getElementById('typeFilter').value = 'pc';
            document.getElementById('typeFilter').disabled = true;
            
            // Add event listeners
            document.getElementById('searchInput').addEventListener('input', filterData);
        });
    </script>
</body>
</html>