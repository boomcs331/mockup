<?php
/**
 * ตัวอย่างการใช้งาน Table Helper
 */

require_once 'TableHelper.php';

// ตัวอย่างข้อมูล
$materials = [
    ['id' => 1, 'product_id' => 'PC001', 'product_name' => 'สกรู M6x20', 'supplier' => 'ABC Supply', 'active' => 1],
    ['id' => 2, 'product_id' => 'PC002', 'product_name' => 'แผ่นเหล็ก 2mm', 'supplier' => 'Steel Co.', 'active' => 1],
    // ... ข้อมูลอื่นๆ
];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตัวอย่างการใช้งาน Table Helper</title>
    
    <!-- Bootstrap CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome CSS -->
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    
    <?= TableHelper::includeAssets() ?>
</head>
<body>
    <div class="container-fluid mt-4">
        
        <!-- ใช้ PHP Helper สร้าง HTML -->
        <div id="materialTable">
            <?= TableHelper::create([
                'containerId' => 'materialTable',
                'title' => '<i class="fas fa-boxes me-2"></i>รายการสินค้า',
                'searchable' => true,
                'exportable' => true,
                'columns' => [
                    ['key' => 'product_id', 'title' => 'รหัสสินค้า', 'icon' => 'fas fa-barcode'],
                    ['key' => 'product_name', 'title' => 'ชื่อสินค้า', 'icon' => 'fas fa-tag'],
                    ['key' => 'supplier', 'title' => 'ผู้จัดจำหน่าย', 'icon' => 'fas fa-truck'],
                    ['key' => 'active', 'title' => 'สถานะ', 'icon' => 'fas fa-toggle-on', 'sortable' => false],
                    ['key' => 'actions', 'title' => 'จัดการ', 'icon' => 'fas fa-cogs', 'sortable' => false]
                ]
            ]) ?>
        </div>
        
    </div>

    <!-- Bootstrap JS -->
    <script src="../js/bootstrap.bundle.min.js"></script>
    
    <script>
        // สร้าง Table Helper instance
        const materialTable = new TableHelper({
            containerId: 'materialTable',
            data: <?= json_encode($materials) ?>,
            columns: [
                {
                    key: 'product_id',
                    title: 'รหัสสินค้า',
                    icon: 'fas fa-barcode',
                    render: (value) => `<strong class="text-primary">${value}</strong>`
                },
                {
                    key: 'product_name',
                    title: 'ชื่อสินค้า',
                    icon: 'fas fa-tag'
                },
                {
                    key: 'supplier',
                    title: 'ผู้จัดจำหน่าย',
                    icon: 'fas fa-truck',
                    render: (value) => `<div class="d-flex align-items-center"><i class="fas fa-truck text-muted me-2"></i>${value}</div>`
                },
                {
                    key: 'active',
                    title: 'สถานะ',
                    icon: 'fas fa-toggle-on',
                    sortable: false,
                    render: (value) => value ? 
                        '<?= TableHelper::badge("ใช้งาน", "success", "fas fa-check-circle") ?>' : 
                        '<?= TableHelper::badge("ไม่ใช้งาน", "danger", "fas fa-times-circle") ?>'
                },
                {
                    key: 'actions',
                    title: 'จัดการ',
                    icon: 'fas fa-cogs',
                    sortable: false,
                    render: (value, item) => `
                        <?= TableHelper::actionButton("ดูรายละเอียด", "showDetail(\${item.id})", "info", "fas fa-eye") ?>
                        <?= TableHelper::actionButton("แก้ไข", "editItem(\${item.id})", "warning", "fas fa-edit") ?>
                    `
                }
            ],
            itemsPerPage: 10,
            searchable: true,
            sortable: true
        });
        
        // ฟังก์ชันสำหรับ actions
        function showDetail(id) {
            alert('แสดงรายละเอียด ID: ' + id);
        }
        
        function editItem(id) {
            alert('แก้ไข ID: ' + id);
        }
        
        function exportTable() {
            alert('ส่งออกข้อมูล');
        }
    </script>
</body>
</html>