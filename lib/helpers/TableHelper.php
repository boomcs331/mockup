<?php
/**
 * Table Helper PHP Class
 * ใช้สำหรับสร้าง HTML structure ของตาราง
 */

class TableHelper {
    
    /**
     * สร้าง HTML สำหรับตารางพร้อม pagination และ search
     * 
     * @param array $config การตั้งค่าตาราง
     * @return string HTML ของตาราง
     */
    public static function create($config) {
        $containerId = $config['containerId'] ?? 'table_container';
        $columns = $config['columns'] ?? [];
        $searchable = $config['searchable'] ?? true;
        $title = $config['title'] ?? '';
        $exportable = $config['exportable'] ?? false;
        
        $searchHtml = '';
        if ($searchable) {
            $searchHtml = '
                <div class="row mb-4">
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="' . $containerId . '_search" placeholder="ค้นหา...">
                    </div>
                    ' . ($exportable ? '
                    <div class="col-md-6 text-end">
                        <button class="btn btn-success" onclick="exportTable()">
                            <i class="fas fa-download me-1"></i>ส่งออก Excel
                        </button>
                    </div>
                    ' : '') . '
                </div>
            ';
        }
        
        $titleHtml = '';
        if ($title) {
            $titleHtml = '
                <div class="row mb-4">
                    <div class="col-12">
                        <h2>' . htmlspecialchars($title) . '</h2>
                    </div>
                </div>
            ';
        }
        
        $headerHtml = '';
        foreach ($columns as $col) {
            $sortable = ($col['sortable'] ?? true) ? 'sortable' : '';
            $onclick = $sortable ? 'onclick="window.tableHelpers[\'' . $containerId . '\'].sortTable(\'' . $col['key'] . '\')"' : '';
            $icon = isset($col['icon']) ? '<i class="' . $col['icon'] . ' me-2"></i>' : '';
            $sortIcon = $sortable ? '<i class="fas fa-sort sort-icon"></i>' : '';
            
            $headerHtml .= '<th class="' . $sortable . '" ' . $onclick . '>' . $icon . htmlspecialchars($col['title']) . $sortIcon . '</th>';
        }
        
        return '
            ' . $titleHtml . '
            ' . $searchHtml . '
            <div class="card table-card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 animated-table">
                            <thead class="sticky-top">
                                <tr>
                                    ' . $headerHtml . '
                                </tr>
                            </thead>
                            <tbody id="' . $containerId . '_tbody">
                            </tbody>
                        </table>
                    </div>
                    
                    <div id="' . $containerId . '_loading" class="text-center p-4" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">กำลังโหลดข้อมูล...</p>
                    </div>
                    
                    <div id="' . $containerId . '_nodata" class="text-center p-5" style="display: none;">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">ไม่พบข้อมูล</h5>
                        <p class="text-muted">ลองค้นหาด้วยคำอื่น</p>
                    </div>
                </div>
            </div>
            
            <nav class="mt-4">
                <ul class="pagination justify-content-center" id="' . $containerId . '_pagination">
                </ul>
            </nav>
        ';
    }
    
    /**
     * สร้าง badge HTML
     */
    public static function badge($text, $type = 'primary', $icon = null) {
        $iconHtml = $icon ? '<i class="' . $icon . ' me-1"></i>' : '';
        return '<span class="badge bg-' . $type . '">' . $iconHtml . htmlspecialchars($text) . '</span>';
    }
    
    /**
     * สร้างปุ่ม action
     */
    public static function actionButton($text, $onclick, $type = 'info', $icon = null, $size = 'sm') {
        $iconHtml = $icon ? '<i class="' . $icon . ' me-1"></i>' : '';
        return '<button class="btn btn-' . $size . ' btn-' . $type . '" onclick="' . $onclick . '" title="' . htmlspecialchars($text) . '">' . $iconHtml . htmlspecialchars($text) . '</button>';
    }
    
    /**
     * สร้าง script สำหรับ include CSS และ JS
     */
    public static function includeAssets($basePath = '../lib') {
        return '
            <link href="' . $basePath . '/css/table-helper.css" rel="stylesheet">
            <script src="' . $basePath . '/js/table-helper.js"></script>
        ';
    }
}