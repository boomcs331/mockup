<?php
session_start();
if (!isset($_SESSION['isLoggedIn']) || ($_SESSION['userRole'] !== 'pc' && $_SESSION['userRole'] !== 'admin')) {
    header('Location: ../login/login.php');
    exit;
}

// Sample transaction data
$transactions = [
    ['transactions_no' => 'TXN001', 'product_id' => 1, 'product_code' => 'PC001', 'product_name' => 'สกรู M6x20', 'type' => 'IN', 'unit' => 'PCS', 'date_transaction' => '2024-01-15', 'remark' => 'New stock arrival'],
    ['transactions_no' => 'TXN002', 'product_id' => 2, 'product_code' => 'PC002', 'product_name' => 'แผ่นเหล็ก 2mm', 'type' => 'OUT', 'unit' => 'PCS', 'date_transaction' => '2024-01-16', 'remark' => 'Assembly order'],
    ['transactions_no' => 'TXN003', 'product_id' => 3, 'product_code' => 'PC003', 'product_name' => 'น็อต M8x30', 'type' => 'IN', 'unit' => 'PCS', 'date_transaction' => '2024-01-17', 'remark' => 'Supplier delivery'],
    ['transactions_no' => 'TXN004', 'product_id' => 4, 'product_code' => 'PC004', 'product_name' => 'สกรู M8x25', 'type' => 'OUT', 'unit' => 'SET', 'date_transaction' => '2024-01-18', 'remark' => 'Customer order'],
    ['transactions_no' => 'TXN005', 'product_id' => 5, 'product_code' => 'PC005', 'product_name' => 'แผ่นอลูมิเนียม 3mm', 'type' => 'IN', 'unit' => 'PCS', 'date_transaction' => '2024-01-19', 'remark' => 'Stock replenishment']
];

// Sample transaction details
$transaction_details = [
    'TXN001' => [
        ['line_no' => 1, 'product_id' => 1, 'product_code' => 'PC001', 'packing' => 100, 'qty_in_box' => 80, 'is_full_box' => 0, 'box_code' => 'BOX001-A', 'status' => 'AVAILABLE'],
        ['line_no' => 2, 'product_id' => 1, 'product_code' => 'PC001', 'packing' => 100, 'qty_in_box' => 100, 'is_full_box' => 1, 'box_code' => 'BOX001-B', 'status' => 'AVAILABLE']
    ],
    'TXN002' => [
        ['line_no' => 1, 'product_id' => 2, 'product_code' => 'PC002', 'packing' => 10, 'qty_in_box' => 3, 'is_full_box' => 0, 'box_code' => 'BOX002-A', 'status' => 'CONSUMED']
    ],
    'TXN003' => [
        ['line_no' => 1, 'product_id' => 3, 'product_code' => 'PC003', 'packing' => 50, 'qty_in_box' => 25, 'is_full_box' => 0, 'box_code' => 'BOX003-A', 'status' => 'AVAILABLE'],
        ['line_no' => 2, 'product_id' => 3, 'product_code' => 'PC003', 'packing' => 50, 'qty_in_box' => 50, 'is_full_box' => 1, 'box_code' => 'BOX003-B', 'status' => 'AVAILABLE']
    ]
];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Transaction - PC Dashboard</title>
    <link href="../lib/css/bootstrap.min.css" rel="stylesheet">
    <link href="../lib/fontawesome/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
</head>
<body>
    <?php include '../components/navbar.php'; ?>

    <div class="container-fluid mt-4">
        <div class="row mb-4">
            <div class="col-12">
                <h2><i class="fas fa-exchange-alt me-2"></i>รายการเคลื่อนไหววัสดุ</h2>
                <p class="text-muted">รายการรับเข้า-จ่ายออก วัสดุ PC</p>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="row mb-4">
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="ค้นหา Transaction..." id="searchInput">
            </div>
            <div class="col-md-3">
                <select class="form-select" id="typeFilter">
                    <option value="">ทุกประเภท</option>
                    <option value="IN">รับเข้า (IN)</option>
                    <option value="OUT">จ่ายออก (OUT)</option>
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
                                <th class="sortable" onclick="sortTable('transactions_no')">
                                    <i class="fas fa-hashtag me-2"></i>เลขที่รายการ
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th class="sortable" onclick="sortTable('product_code')">
                                    <i class="fas fa-barcode me-2"></i>รหัสสินค้า
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th class="sortable" onclick="sortTable('product_name')">
                                    <i class="fas fa-tag me-2"></i>ชื่อสินค้า
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th class="sortable" onclick="sortTable('type')">
                                    <i class="fas fa-exchange-alt me-2"></i>ประเภท
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th><i class="fas fa-ruler me-2"></i>หน่วย</th>
                                <th class="sortable" onclick="sortTable('date_transaction')">
                                    <i class="fas fa-calendar me-2"></i>วันที่
                                    <i class="fas fa-sort sort-icon"></i>
                                </th>
                                <th><i class="fas fa-comment me-2"></i>หมายเหตุ</th>
                                <th class="text-center"><i class="fas fa-cogs me-2"></i>จัดการ</th>
                            </tr>
                        </thead>
                        <tbody id="transactionTable">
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

    <!-- QR Code Modal -->
    <div class="modal fade" id="qrModal" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">QR Code - <span id="qrBoxCode"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <canvas id="qrCanvas" class="mb-3"></canvas>
                    <p class="text-muted">สแกน QR Code เพื่อติดตามชิ้นงาน</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="downloadQR()">ดาวน์โหลด</button>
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
    
    .table-row-highlight {
        animation: highlightRow 1s ease;
    }
    
    @keyframes highlightRow {
        0% { background: rgba(102, 126, 234, 0.3); }
        100% { background: transparent; }
    }
    </style>
    
    <script>
        const transactions = <?= json_encode($transactions) ?>;
        const transactionDetails = <?= json_encode($transaction_details) ?>;
        
        let currentPage = 1;
        const itemsPerPage = 10;
        let filteredTransactions = transactions;
        let sortDirection = {};
        
        function displayTransactions(transactionsToShow, page = 1) {
            const startIndex = (page - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedTransactions = transactionsToShow.slice(startIndex, endIndex);
            
            const tbody = document.getElementById('transactionTable');
            const noDataMessage = document.getElementById('noDataMessage');
            
            if (paginatedTransactions.length === 0) {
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
                
                paginatedTransactions.forEach((item, index) => {
                    const typeBadge = item.type === 'IN' ? 
                        '<span class="badge bg-success"><i class="fas fa-arrow-down me-1"></i>รับเข้า</span>' : 
                        '<span class="badge bg-danger"><i class="fas fa-arrow-up me-1"></i>จ่ายออก</span>';
                    
                    const row = document.createElement('tr');
                    row.style.animationDelay = `${index * 0.1}s`;
                    row.innerHTML = `
                        <td><strong class="text-primary">${item.transactions_no}</strong></td>
                        <td><span class="badge bg-secondary">${item.product_code}</span></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-cube text-muted me-2"></i>
                                <strong>${item.product_name}</strong>
                            </div>
                        </td>
                        <td>${typeBadge}</td>
                        <td><span class="badge bg-info">${item.unit}</span></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar text-muted me-2"></i>
                                ${new Date(item.date_transaction).toLocaleDateString('th-TH')}
                            </div>
                        </td>
                        <td><small class="text-muted">${item.remark}</small></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-info" onclick="showDetails('${item.transactions_no}')" title="ดูรายละเอียด">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
                
                hideLoading();
                updatePagination(transactionsToShow.length, page);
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
            
            filteredTransactions.sort((a, b) => {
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
            displayTransactions(filteredTransactions, currentPage);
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
            const totalPages = Math.ceil(filteredTransactions.length / itemsPerPage);
            if (page > totalPages) return;
            
            currentPage = page;
            displayTransactions(filteredTransactions, currentPage);
        }
        
        function filterData() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const typeFilter = document.getElementById('typeFilter').value;
            
            filteredTransactions = transactions.filter(item => {
                const matchesSearch = item.transactions_no.toLowerCase().includes(searchTerm) || 
                                    item.product_code.toLowerCase().includes(searchTerm) ||
                                    item.product_name.toLowerCase().includes(searchTerm) ||
                                    item.remark.toLowerCase().includes(searchTerm);
                const matchesType = typeFilter === '' || item.type === typeFilter;
                
                return matchesSearch && matchesType;
            });
            
            currentPage = 1;
            displayTransactions(filteredTransactions, currentPage);
        }
        
        function showDetails(transactionNo) {
            const modalTitle = document.getElementById('modalTitle');
            const modalBody = document.getElementById('modalBody');

            modalTitle.textContent = `รายละเอียดรายการ - ${transactionNo}`;

            const details = transactionDetails[transactionNo] || [];
            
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

                details.forEach((detail, index) => {
                    const statusBadge = detail.status === 'AVAILABLE' ? 
                        '<span class="badge bg-success">พร้อมใช้</span>' : 
                        '<span class="badge bg-danger">ใช้แล้ว</span>';
                    
                    const canvasId = `qr_${transactionNo}_${index}`;
                    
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
                    details.forEach((detail, index) => {
                        const transaction = transactions.find(t => t.transactions_no === transactionNo);
                        const dateReceived = transaction ? transaction.date_transaction : new Date().toISOString().split('T')[0];
                        const runNo = detail.box_code.split('-').pop();
                        const qrData = `${detail.product_code}/${detail.qty_in_box}/${runNo}/${dateReceived}`;
                        
                        const canvasId = `qr_${transactionNo}_${index}`;
                        const canvas = document.getElementById(canvasId);
                        
                        if (canvas) {
                            // Simple fallback - show QR data as text if library fails
                            const ctx = canvas.getContext('2d');
                            ctx.fillStyle = '#000';
                            ctx.font = '8px Arial';
                            ctx.fillText(qrData, 5, 20);
                            ctx.fillText('(QR Data)', 5, 35);
                            
                            // Try to generate actual QR code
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
        
        function showQRCode(productCode, quantity, boxCode, transactionNo) {
            const qrModal = document.getElementById('qrModal');
            const qrBoxCode = document.getElementById('qrBoxCode');
            const qrCanvas = document.getElementById('qrCanvas');
            
            const transaction = transactions.find(t => t.transactions_no === transactionNo);
            const dateReceived = transaction ? transaction.date_transaction : new Date().toISOString().split('T')[0];
            const runNo = boxCode.split('-').pop();
            const qrData = `${productCode}/${quantity}/${runNo}/${dateReceived}`;
            
            qrBoxCode.textContent = boxCode;
            
            if (typeof QRCode !== 'undefined') {
                QRCode.toCanvas(qrCanvas, qrData, {
                    width: 200,
                    height: 200,
                    margin: 2,
                    color: {
                        dark: '#000000',
                        light: '#FFFFFF'
                    }
                }, function (error) {
                    if (error) console.error(error);
                });
            }
            
            const modal = new bootstrap.Modal(qrModal);
            modal.show();
        }
        
        function downloadQR() {
            const canvas = document.getElementById('qrCanvas');
            const boxCode = document.getElementById('qrBoxCode').textContent;
            
            const link = document.createElement('a');
            link.download = `QR_${boxCode}.png`;
            link.href = canvas.toDataURL();
            link.click();
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            displayTransactions(filteredTransactions, 1);
            
            // Add event listeners
            document.getElementById('searchInput').addEventListener('input', filterData);
            document.getElementById('typeFilter').addEventListener('change', filterData);
        });
    </script>
</body>
</html>/bootstrap.bundle.min.js"></script>
    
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
    
    .table-row-highlight {
        animation: highlightRow 1s ease;
    }
    
    @keyframes highlightRow {
        0% { background: rgba(102, 126, 234, 0.3); }
        100% { background: transparent; }
    }
    </style>
    
    <script>
        const transactions = <?= json_encode($transactions) ?>;
        const transactionDetails = <?= json_encode($transaction_details) ?>;
        
        let currentPage = 1;
        const itemsPerPage = 10;
        let filteredTransactions = transactions;
        let sortDirection = {};
        
        function displayTransactions(transactionsToShow, page = 1) {
            const startIndex = (page - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedTransactions = transactionsToShow.slice(startIndex, endIndex);
            
            const tbody = document.getElementById('transactionTable');
            const noDataMessage = document.getElementById('noDataMessage');
            
            if (paginatedTransactions.length === 0) {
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
                
                paginatedTransactions.forEach((item, index) => {
                    const typeBadge = item.type === 'IN' ? 
                        '<span class="badge bg-success"><i class="fas fa-arrow-down me-1"></i>รับเข้า</span>' : 
                        '<span class="badge bg-danger"><i class="fas fa-arrow-up me-1"></i>จ่ายออก</span>';
                    
                    const row = document.createElement('tr');
                    row.style.animationDelay = `${index * 0.1}s`;
                    row.innerHTML = `
                        <td><strong class="text-primary">${item.transactions_no}</strong></td>
                        <td><span class="badge bg-secondary">${item.product_code}</span></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-cube text-muted me-2"></i>
                                <strong>${item.product_name}</strong>
                            </div>
                        </td>
                        <td>${typeBadge}</td>
                        <td><span class="badge bg-info">${item.unit}</span></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar text-muted me-2"></i>
                                ${new Date(item.date_transaction).toLocaleDateString('th-TH')}
                            </div>
                        </td>
                        <td><small class="text-muted">${item.remark}</small></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-info" onclick="showDetails('${item.transactions_no}')" title="ดูรายละเอียด">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
                
                hideLoading();
                updatePagination(transactionsToShow.length, page);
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
            
            filteredTransactions.sort((a, b) => {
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
            displayTransactions(filteredTransactions, currentPage);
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
            const totalPages = Math.ceil(filteredTransactions.length / itemsPerPage);
            if (page > totalPages) return;
            
            currentPage = page;
            displayTransactions(filteredTransactions, currentPage);
        }
        
        function filterData() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const typeFilter = document.getElementById('typeFilter').value;
            
            filteredTransactions = transactions.filter(item => {
                const matchesSearch = item.transactions_no.toLowerCase().includes(searchTerm) || 
                                    item.product_code.toLowerCase().includes(searchTerm) ||
                                    item.product_name.toLowerCase().includes(searchTerm) ||
                                    item.remark.toLowerCase().includes(searchTerm);
                const matchesType = typeFilter === '' || item.type === typeFilter;
                
                return matchesSearch && matchesType;
            });
            
            currentPage = 1;
            displayTransactions(filteredTransactions, currentPage);
        }
        
        function showDetails(transactionNo) {
            const modalTitle = document.getElementById('modalTitle');
            const modalBody = document.getElementById('modalBody');

            modalTitle.textContent = `Transaction Details - ${transactionNo}`;

            const details = transactionDetails[transactionNo] || [];
            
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

                details.forEach((detail, index) => {
                    const statusBadge = detail.status === 'AVAILABLE' ? 
                        '<span class="badge bg-success">พร้อมใช้</span>' : 
                        '<span class="badge bg-danger">ใช้แล้ว</span>';
                    
                    const canvasId = `qr_${transactionNo}_${index}`;
                    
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
                

            }

            const modal = new bootstrap.Modal(document.getElementById('detailModal'));
            modal.show();
        }
        
        function showQRCode(productCode, quantity, boxCode, transactionNo) {
            const qrModal = document.getElementById('qrModal');
            const qrBoxCode = document.getElementById('qrBoxCode');
            const qrCanvas = document.getElementById('qrCanvas');
            
            // Find transaction date
            const transaction = transactions.find(t => t.transactions_no === transactionNo);
            const dateReceived = transaction ? transaction.date_transaction : new Date().toISOString().split('T')[0];
            
            // Extract run number from box code (last part after dash)
            const runNo = boxCode.split('-').pop();
            
            // Create QR data: Product_code/จำนวน/runNo/วันที่รับเข้า
            const qrData = `${productCode}/${quantity}/${runNo}/${dateReceived}`;
            
            qrBoxCode.textContent = boxCode;
            
            // Generate QR Code with tracking data
            QRCode.toCanvas(qrCanvas, qrData, {
                width: 200,
                height: 200,
                margin: 2,
                color: {
                    dark: '#000000',
                    light: '#FFFFFF'
                }
            }, function (error) {
                if (error) console.error(error);
            });
            
            const modal = new bootstrap.Modal(qrModal);
            modal.show();
        }
        
        function downloadQR() {
            const canvas = document.getElementById('qrCanvas');
            const boxCode = document.getElementById('qrBoxCode').textContent;
            
            const link = document.createElement('a');
            link.download = `QR_${boxCode}.png`;
            link.href = canvas.toDataURL();
            link.click();
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            displayTransactions(filteredTransactions, 1);
            
            // Add event listeners
            document.getElementById('searchInput').addEventListener('input', filterData);
            document.getElementById('typeFilter').addEventListener('change', filterData);
        });
    </script>
</body>
</html>