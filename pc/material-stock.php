<?php
session_start();
if (!isset($_SESSION['isLoggedIn']) || ($_SESSION['userRole'] !== 'pc' && $_SESSION['userRole'] !== 'admin')) {
    header('Location: ../login/login.php');
    exit;
}

require_once '../lib/helpers/TableHelper.php';

// All PC materials from material.php
$materials = [
    ['id' => 1, 'product_id' => 'PC001', 'product_name' => 'สกรู M6x20', 'packing' => 100, 'lr' => 'LH', 'supplier' => 'ABC Supply', 'min_stock' => 50, 'due' => 2, 'type' => 'pc', 'location_plan' => 'A-01-01', 'img' => 'screw_m6.jpg', 'active' => 1],
    ['id' => 2, 'product_id' => 'PC002', 'product_name' => 'แผ่นเหล็ก 2mm', 'packing' => 10, 'lr' => null, 'supplier' => 'Steel Co.', 'min_stock' => 20, 'due' => 3, 'type' => 'pc', 'location_plan' => 'B-02-01', 'img' => 'steel_2mm.jpg', 'active' => 1],
    ['id' => 5, 'product_id' => 'PC003', 'product_name' => 'น็อต M8x30', 'packing' => 50, 'lr' => 'RH', 'supplier' => 'Hardware Store', 'min_stock' => 25, 'due' => 4, 'type' => 'pc', 'location_plan' => 'A-01-02', 'img' => 'bolt_m8.jpg', 'active' => 0],
    ['id' => 6, 'product_id' => 'PC004', 'product_name' => 'สกรู M8x25', 'packing' => 200, 'lr' => 'LH', 'supplier' => 'ABC Supply', 'min_stock' => 75, 'due' => 2, 'type' => 'pc', 'location_plan' => 'A-01-03', 'img' => null, 'active' => 1],
    ['id' => 7, 'product_id' => 'PC005', 'product_name' => 'แผ่นอลูมิเนียม 3mm', 'packing' => 5, 'lr' => null, 'supplier' => 'Metal Works', 'min_stock' => 15, 'due' => 3, 'type' => 'pc', 'location_plan' => 'B-02-02', 'img' => 'aluminum.jpg', 'active' => 1],
    ['id' => 10, 'product_id' => 'PC006', 'product_name' => 'สายไฟ 2.5mm²', 'packing' => 100, 'lr' => null, 'supplier' => 'Electric Co.', 'min_stock' => 200, 'due' => 2, 'type' => 'pc', 'location_plan' => 'E-01-01', 'img' => 'wire.jpg', 'active' => 1],
    ['id' => 11, 'product_id' => 'PC007', 'product_name' => 'ท่อ PVC 4 นิ้ว', 'packing' => 6, 'lr' => null, 'supplier' => 'Pipe Supply', 'min_stock' => 30, 'due' => 3, 'type' => 'pc', 'location_plan' => 'F-01-01', 'img' => null, 'active' => 1],
    ['id' => 14, 'product_id' => 'PC008', 'product_name' => 'สกรู M10x40', 'packing' => 75, 'lr' => 'RH', 'supplier' => 'Hardware Store', 'min_stock' => 40, 'due' => 4, 'type' => 'pc', 'location_plan' => 'A-02-01', 'img' => 'screw_m10.jpg', 'active' => 1],
    ['id' => 15, 'product_id' => 'PC009', 'product_name' => 'แผ่นทองเหลือง 1mm', 'packing' => 20, 'lr' => null, 'supplier' => 'Metal Works', 'min_stock' => 25, 'due' => 2, 'type' => 'pc', 'location_plan' => 'B-03-01', 'img' => null, 'active' => 0],
    ['id' => 18, 'product_id' => 'PC010', 'product_name' => 'สายไฟ 4mm²', 'packing' => 50, 'lr' => null, 'supplier' => 'Electric Co.', 'min_stock' => 100, 'due' => 2, 'type' => 'pc', 'location_plan' => 'E-01-02', 'img' => null, 'active' => 1],
    ['id' => 19, 'product_id' => 'PC011', 'product_name' => 'ท่อเหล็ก 2 นิ้ว', 'packing' => 12, 'lr' => null, 'supplier' => 'Steel Co.', 'min_stock' => 20, 'due' => 4, 'type' => 'pc', 'location_plan' => 'B-04-01', 'img' => 'steel_pipe.jpg', 'active' => 1],
    ['id' => 22, 'product_id' => 'PC012', 'product_name' => 'น็อต M12x50', 'packing' => 25, 'lr' => 'LH', 'supplier' => 'ABC Supply', 'min_stock' => 15, 'due' => 5, 'type' => 'pc', 'location_plan' => 'A-02-02', 'img' => null, 'active' => 1],
    ['id' => 23, 'product_id' => 'PC013', 'product_name' => 'แผ่นพลาสติก 5mm', 'packing' => 8, 'lr' => null, 'supplier' => 'Plastic World', 'min_stock' => 12, 'due' => 3, 'type' => 'pc', 'location_plan' => 'G-01-01', 'img' => 'plastic.jpg', 'active' => 1],
    ['id' => 26, 'product_id' => 'PC014', 'product_name' => 'สายไฟ 6mm²', 'packing' => 25, 'lr' => null, 'supplier' => 'Electric Co.', 'min_stock' => 50, 'due' => 4, 'type' => 'pc', 'location_plan' => 'E-02-01', 'img' => null, 'active' => 0],
    ['id' => 27, 'product_id' => 'PC015', 'product_name' => 'ท่อ PVC 6 นิ้ว', 'packing' => 4, 'lr' => null, 'supplier' => 'Pipe Supply', 'min_stock' => 16, 'due' => 3, 'type' => 'pc', 'location_plan' => 'F-01-02', 'img' => 'pvc_6.jpg', 'active' => 1],
    ['id' => 30, 'product_id' => 'PC016', 'product_name' => 'สกรู M5x15', 'packing' => 500, 'lr' => 'RH', 'supplier' => 'Hardware Store', 'min_stock' => 250, 'due' => 2, 'type' => 'pc', 'location_plan' => 'A-03-01', 'img' => null, 'active' => 1],
    ['id' => 31, 'product_id' => 'PC017', 'product_name' => 'แผ่นไม้อัด 12mm', 'packing' => 3, 'lr' => null, 'supplier' => 'Wood Supply', 'min_stock' => 9, 'due' => 4, 'type' => 'pc', 'location_plan' => 'H-01-01', 'img' => 'plywood.jpg', 'active' => 1],
    ['id' => 34, 'product_id' => 'PC018', 'product_name' => 'สายไฟ 10mm²', 'packing' => 10, 'lr' => null, 'supplier' => 'Electric Co.', 'min_stock' => 20, 'due' => 5, 'type' => 'pc', 'location_plan' => 'E-02-02', 'img' => 'wire_10mm.jpg', 'active' => 1],
    ['id' => 35, 'product_id' => 'PC019', 'product_name' => 'ท่อเหล็กกล่อง 1x2 นิ้ว', 'packing' => 6, 'lr' => null, 'supplier' => 'Steel Co.', 'min_stock' => 18, 'due' => 3, 'type' => 'pc', 'location_plan' => 'B-05-01', 'img' => null, 'active' => 1],
    ['id' => 38, 'product_id' => 'PC020', 'product_name' => 'น็อต M6x25', 'packing' => 100, 'lr' => 'LH', 'supplier' => 'ABC Supply', 'min_stock' => 50, 'due' => 2, 'type' => 'pc', 'location_plan' => 'A-03-02', 'img' => null, 'active' => 0],
    ['id' => 39, 'product_id' => 'PC021', 'product_name' => 'แผ่นสแตนเลส 1.5mm', 'packing' => 15, 'lr' => null, 'supplier' => 'Metal Works', 'min_stock' => 30, 'due' => 3, 'type' => 'pc', 'location_plan' => 'B-05-02', 'img' => 'stainless.jpg', 'active' => 1],
    ['id' => 42, 'product_id' => 'PC022', 'product_name' => 'สายไฟ 16mm²', 'packing' => 5, 'lr' => null, 'supplier' => 'Electric Co.', 'min_stock' => 10, 'due' => 6, 'type' => 'pc', 'location_plan' => 'E-03-01', 'img' => null, 'active' => 1],
    ['id' => 43, 'product_id' => 'PC023', 'product_name' => 'ท่อ PVC 8 นิ้ว', 'packing' => 2, 'lr' => null, 'supplier' => 'Pipe Supply', 'min_stock' => 8, 'due' => 4, 'type' => 'pc', 'location_plan' => 'F-02-01', 'img' => 'pvc_8.jpg', 'active' => 1],
    ['id' => 46, 'product_id' => 'PC024', 'product_name' => 'สกรู M4x12', 'packing' => 1000, 'lr' => 'RH', 'supplier' => 'Hardware Store', 'min_stock' => 500, 'due' => 2, 'type' => 'pc', 'location_plan' => 'A-04-01', 'img' => null, 'active' => 1],
    ['id' => 47, 'product_id' => 'PC025', 'product_name' => 'แผ่นไฟเบอร์กลาส 4mm', 'packing' => 6, 'lr' => null, 'supplier' => 'Composite Co.', 'min_stock' => 12, 'due' => 3, 'type' => 'pc', 'location_plan' => 'I-01-01', 'img' => 'fiberglass.jpg', 'active' => 1],
    ['id' => 50, 'product_id' => 'PC026', 'product_name' => 'สายไฟ 25mm²', 'packing' => 2, 'lr' => null, 'supplier' => 'Electric Co.', 'min_stock' => 4, 'due' => 8, 'type' => 'pc', 'location_plan' => 'E-03-02', 'img' => 'wire_25mm.jpg', 'active' => 1]
];

// Generate stock data with random current stock
$stocks = [];
foreach ($materials as $material) {
    $current = rand(0, $material['min_stock'] * 3); // Random stock 0-3x min_stock
    $max = $material['min_stock'] * 5; // Max is 5x min_stock
    
    // Determine status
    $status = 'ปกติ';
    if ($current == 0) {
        $status = 'หมด';
    } elseif ($current < $material['min_stock']) {
        $status = 'เหลือน้อย';
    } elseif ($current > $max) {
        $status = 'เกิน';
    }
    
    $stocks[] = [
        'id' => $material['id'],
        'product_id' => $material['product_id'],
        'name' => $material['product_name'],
        'current' => $current,
        'min' => $material['min_stock'],
        'max' => $max,
        'status' => $status,
        'supplier' => $material['supplier'],
        'location' => $material['location_plan']
    ];
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สถานะสต็อก - CCI</title>
    <link href="../lib/css/bootstrap.min.css" rel="stylesheet">
    <link href="../lib/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="../lib/css/table-helper.css" rel="stylesheet">
</head>
<body>
    <?php include '../components/navbar.php'; ?>
    
    <div class="container-fluid mt-4">
        <div class="row mb-4">
            <div class="col-12">
                <h2><i class="fas fa-warehouse me-2"></i>สถานะสต็อก</h2>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body text-center">
                        <h5>หมด</h5>
                        <h3>1</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h5>เหลือน้อย</h5>
                        <h3>1</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h5>ปกติ</h5>
                        <h3>2</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h5>เกิน</h5>
                        <h3>1</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="row mb-4">
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="ค้นหาสต็อก..." id="searchInput">
            </div>
            <div class="col-md-3">
                <select class="form-select" id="statusFilter">
                    <option value="">ทุกสถานะ</option>
                    <option value="หมด">หมด</option>
                    <option value="เหลือน้อย">เหลือน้อย</option>
                    <option value="ปกติ">ปกติ</option>
                    <option value="เกิน">เกิน</option>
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
                                <th class="sortable" onclick="sortTable('name')">
                                    <i class="fas fa-tag me-2"></i>ชื่อวัสดุ
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th class="sortable" onclick="sortTable('supplier')">
                                    <i class="fas fa-truck me-2"></i>ผู้จัดจำหน่าย
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th class="sortable" onclick="sortTable('location')">
                                    <i class="fas fa-map-marker-alt me-2"></i>ตำแหน่ง
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th class="sortable" onclick="sortTable('current')">
                                    <i class="fas fa-boxes me-2"></i>จำนวนปัจจุบัน
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th class="sortable" onclick="sortTable('min')">
                                    <i class="fas fa-arrow-down me-2"></i>ขั้นต่ำ
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th class="sortable" onclick="sortTable('max')">
                                    <i class="fas fa-arrow-up me-2"></i>ขั้นสูง
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th class="sortable" onclick="sortTable('status')">
                                    <i class="fas fa-chart-line me-2"></i>สถานะ
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="stockTable">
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
    </style>
    
    <script>
        const stocks = <?= json_encode($stocks) ?>;
        
        let currentPage = 1;
        const itemsPerPage = 10;
        let filteredStocks = stocks;
        let sortDirection = {};
        
        function displayStocks(stocksToShow, page = 1) {
            const startIndex = (page - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedStocks = stocksToShow.slice(startIndex, endIndex);
            
            const tbody = document.getElementById('stockTable');
            const noDataMessage = document.getElementById('noDataMessage');
            
            if (paginatedStocks.length === 0) {
                tbody.innerHTML = '';
                noDataMessage.style.display = 'block';
                document.querySelector('.pagination').style.display = 'none';
                return;
            }
            
            noDataMessage.style.display = 'none';
            document.querySelector('.pagination').style.display = 'flex';
            
            showLoading();
            
            setTimeout(() => {
                tbody.innerHTML = '';
                
                paginatedStocks.forEach((item, index) => {
                    let badgeClass = '';
                    switch(item.status) {
                        case 'หมด': badgeClass = 'bg-danger'; break;
                        case 'เหลือน้อย': badgeClass = 'bg-warning'; break;
                        case 'ปกติ': badgeClass = 'bg-success'; break;
                        case 'เกิน': badgeClass = 'bg-info'; break;
                    }
                    
                    const row = document.createElement('tr');
                    row.style.animationDelay = `${index * 0.1}s`;
                    row.innerHTML = `
                        <td><strong class="text-primary">${item.product_id}</strong></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-cube text-muted me-2"></i>
                                <strong>${item.name}</strong>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-truck text-muted me-2"></i>
                                ${item.supplier}
                            </div>
                        </td>
                        <td><span class="badge bg-secondary"><i class="fas fa-map-marker-alt me-1"></i>${item.location}</span></td>
                        <td><span class="badge bg-secondary">${item.current.toLocaleString()}</span></td>
                        <td><span class="badge bg-warning text-dark">${item.min.toLocaleString()}</span></td>
                        <td><span class="badge bg-info">${item.max.toLocaleString()}</span></td>
                        <td><span class="badge ${badgeClass}">${item.status}</span></td>
                    `;
                    tbody.appendChild(row);
                });
                
                hideLoading();
                updatePagination(stocksToShow.length, page);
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
            
            document.querySelectorAll('.sort-icon').forEach(icon => {
                icon.className = 'fas fa-sort sort-icon';
            });
            
            const clickedIcon = event.target.closest('th').querySelector('.sort-icon');
            clickedIcon.className = `fas fa-sort-${direction === 'asc' ? 'up' : 'down'} sort-icon`;
            
            filteredStocks.sort((a, b) => {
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
            displayStocks(filteredStocks, currentPage);
        }
        
        function updatePagination(totalItems, currentPage) {
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const pagination = document.querySelector('.pagination');
            
            let paginationHTML = '';
            
            paginationHTML += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="changePage(${currentPage - 1})">ก่อนหน้า</a>
            </li>`;
            
            for (let i = 1; i <= totalPages; i++) {
                if (i === currentPage) {
                    paginationHTML += `<li class="page-item active"><a class="page-link" href="#">${i}</a></li>`;
                } else {
                    paginationHTML += `<li class="page-item"><a class="page-link" href="#" onclick="changePage(${i})">${i}</a></li>`;
                }
            }
            
            paginationHTML += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="changePage(${currentPage + 1})">ถัดไป</a>
            </li>`;
            
            pagination.innerHTML = paginationHTML;
        }
        
        function changePage(page) {
            if (page < 1) return;
            const totalPages = Math.ceil(filteredStocks.length / itemsPerPage);
            if (page > totalPages) return;
            
            currentPage = page;
            displayStocks(filteredStocks, currentPage);
        }
        
        function filterData() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            
            filteredStocks = stocks.filter(item => {
                const matchesSearch = item.product_id.toLowerCase().includes(searchTerm) || 
                                    item.name.toLowerCase().includes(searchTerm) ||
                                    item.supplier.toLowerCase().includes(searchTerm) ||
                                    item.location.toLowerCase().includes(searchTerm) ||
                                    item.status.toLowerCase().includes(searchTerm);
                const matchesStatus = statusFilter === '' || item.status === statusFilter;
                
                return matchesSearch && matchesStatus;
            });
            
            currentPage = 1;
            displayStocks(filteredStocks, currentPage);
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            displayStocks(filteredStocks, 1);
            
            // Add event listeners
            document.getElementById('searchInput').addEventListener('input', filterData);
            document.getElementById('statusFilter').addEventListener('change', filterData);
        });
    </script>
</body>
</html>