/**
 * Table Helper JavaScript
 * ใช้สำหรับสร้างตารางที่มี pagination, search และ sort
 */

class TableHelper {
    constructor(config) {
        this.data = config.data || [];
        this.containerId = config.containerId;
        this.columns = config.columns || [];
        this.itemsPerPage = config.itemsPerPage || 10;
        this.searchable = config.searchable !== false;
        this.sortable = config.sortable !== false;
        
        this.currentPage = 1;
        this.filteredData = [...this.data];
        this.sortDirection = {};
        
        this.init();
    }
    
    init() {
        this.createTable();
        this.displayData();
        if (this.searchable) this.setupSearch();
    }
    
    createTable() {
        const container = document.getElementById(this.containerId);
        
        let searchHtml = '';
        if (this.searchable) {
            searchHtml = `
                <div class="row mb-3">
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="${this.containerId}_search" placeholder="ค้นหา...">
                    </div>
                </div>
            `;
        }
        
        const tableHtml = `
            ${searchHtml}
            <div class="card table-card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 animated-table">
                            <thead class="sticky-top">
                                <tr>
                                    ${this.columns.map(col => `
                                        <th ${col.sortable !== false && this.sortable ? `class="sortable" onclick="window.tableHelpers['${this.containerId}'].sortTable('${col.key}')"` : ''}>
                                            ${col.icon ? `<i class="${col.icon} me-2"></i>` : ''}${col.title}
                                            ${col.sortable !== false && this.sortable ? '<i class="fas fa-sort sort-icon"></i>' : ''}
                                        </th>
                                    `).join('')}
                                </tr>
                            </thead>
                            <tbody id="${this.containerId}_tbody">
                            </tbody>
                        </table>
                    </div>
                    
                    <div id="${this.containerId}_loading" class="text-center p-4" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">กำลังโหลดข้อมูล...</p>
                    </div>
                    
                    <div id="${this.containerId}_nodata" class="text-center p-5" style="display: none;">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">ไม่พบข้อมูล</h5>
                        <p class="text-muted">ลองค้นหาด้วยคำอื่น</p>
                    </div>
                </div>
            </div>
            
            <nav class="mt-4">
                <ul class="pagination justify-content-center" id="${this.containerId}_pagination">
                </ul>
            </nav>
        `;
        
        container.innerHTML = tableHtml;
        
        // Store instance globally for onclick handlers
        if (!window.tableHelpers) window.tableHelpers = {};
        window.tableHelpers[this.containerId] = this;
    }
    
    displayData(page = 1) {
        const startIndex = (page - 1) * this.itemsPerPage;
        const endIndex = startIndex + this.itemsPerPage;
        const paginatedData = this.filteredData.slice(startIndex, endIndex);
        
        const tbody = document.getElementById(`${this.containerId}_tbody`);
        const noDataDiv = document.getElementById(`${this.containerId}_nodata`);
        const pagination = document.getElementById(`${this.containerId}_pagination`);
        
        if (paginatedData.length === 0) {
            tbody.innerHTML = '';
            noDataDiv.style.display = 'block';
            pagination.style.display = 'none';
            return;
        }
        
        noDataDiv.style.display = 'none';
        pagination.style.display = 'flex';
        
        this.showLoading();
        
        setTimeout(() => {
            tbody.innerHTML = '';
            
            paginatedData.forEach((item, index) => {
                const row = document.createElement('tr');
                row.style.animationDelay = `${index * 0.05}s`;
                
                const cells = this.columns.map(col => {
                    if (col.render) {
                        return col.render(item[col.key], item);
                    }
                    return item[col.key] || '';
                });
                
                row.innerHTML = cells.map(cell => `<td>${cell}</td>`).join('');
                tbody.appendChild(row);
            });
            
            this.hideLoading();
            this.updatePagination(this.filteredData.length, page);
        }, 200);
    }
    
    setupSearch() {
        const searchInput = document.getElementById(`${this.containerId}_search`);
        searchInput.addEventListener('input', (e) => {
            this.filterData(e.target.value);
        });
    }
    
    filterData(searchTerm = '') {
        const term = searchTerm.toLowerCase();
        
        this.filteredData = this.data.filter(item => {
            return this.columns.some(col => {
                const value = item[col.key];
                return value && value.toString().toLowerCase().includes(term);
            });
        });
        
        this.currentPage = 1;
        this.displayData(this.currentPage);
    }
    
    sortTable(column) {
        const direction = this.sortDirection[column] === 'asc' ? 'desc' : 'asc';
        this.sortDirection[column] = direction;
        
        // Update sort icons
        document.querySelectorAll(`#${this.containerId} .sort-icon`).forEach(icon => {
            icon.className = 'fas fa-sort sort-icon';
        });
        
        const clickedIcon = event.target.closest('th').querySelector('.sort-icon');
        if (clickedIcon) {
            clickedIcon.className = `fas fa-sort-${direction === 'asc' ? 'up' : 'down'} sort-icon`;
        }
        
        this.filteredData.sort((a, b) => {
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
        
        this.currentPage = 1;
        this.displayData(this.currentPage);
    }
    
    updatePagination(totalItems, currentPage) {
        const totalPages = Math.ceil(totalItems / this.itemsPerPage);
        const pagination = document.getElementById(`${this.containerId}_pagination`);
        
        let paginationHTML = '';
        
        // Previous button
        paginationHTML += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="window.tableHelpers['${this.containerId}'].changePage(${currentPage - 1})">ก่อนหน้า</a>
        </li>`;
        
        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            if (i === currentPage) {
                paginationHTML += `<li class="page-item active"><a class="page-link" href="#">${i}</a></li>`;
            } else {
                paginationHTML += `<li class="page-item"><a class="page-link" href="#" onclick="window.tableHelpers['${this.containerId}'].changePage(${i})">${i}</a></li>`;
            }
        }
        
        // Next button
        paginationHTML += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="window.tableHelpers['${this.containerId}'].changePage(${currentPage + 1})">ถัดไป</a>
        </li>`;
        
        pagination.innerHTML = paginationHTML;
    }
    
    changePage(page) {
        if (page < 1) return;
        const totalPages = Math.ceil(this.filteredData.length / this.itemsPerPage);
        if (page > totalPages) return;
        
        this.currentPage = page;
        this.displayData(this.currentPage);
    }
    
    showLoading() {
        document.getElementById(`${this.containerId}_loading`).style.display = 'block';
    }
    
    hideLoading() {
        document.getElementById(`${this.containerId}_loading`).style.display = 'none';
    }
    
    // Public methods
    updateData(newData) {
        this.data = newData;
        this.filteredData = [...newData];
        this.currentPage = 1;
        this.displayData();
    }
    
    refresh() {
        this.displayData(this.currentPage);
    }
}