<?php
$pageTitle = 'SMR Reports - Supplier Monitoring';
$currentPage = 'smr';
ob_start();
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Supplier Monitoring Reports (SMR)</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">SMR Reports</li>
            </ol>
        </nav>
    </div>
    <div>
        <?php if ($this->authService->hasPermission('EXPORT_SMR')): ?>
            <div class="btn-group me-2">
                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-download"></i> Export
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" onclick="exportReport('excel')">Excel</a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportReport('pdf')">PDF</a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportReport('csv')">CSV</a></li>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if ($this->authService->hasPermission('CREATE_SMR')): ?>
            <a href="/reports/smr/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> New Report
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="d-flex justify-content-between">
                <div>
                    <small>TOTAL REPORTS</small>
                    <h3><?php echo number_format($summary['total_reports'] ?? 0); ?></h3>
                </div>
                <div class="icon">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="d-flex justify-content-between">
                <div>
                    <small>TOTAL PROCESSED (KG)</small>
                    <h3><?php echo number_format($summary['total_processed'] ?? 0, 2); ?></h3>
                </div>
                <div class="icon">
                    <i class="fas fa-weight"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="d-flex justify-content-between">
                <div>
                    <small>AVG RECOVERY</small>
                    <h3><?php echo number_format($summary['avg_recovery'] ?? 0, 2); ?>%</h3>
                </div>
                <div class="icon">
                    <i class="fas fa-percentage"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card info">
            <div class="d-flex justify-content-between">
                <div>
                    <small>BEST RECOVERY</small>
                    <h3><?php echo number_format($summary['max_recovery'] ?? 0, 2); ?>%</h3>
                </div>
                <div class="icon">
                    <i class="fas fa-trophy"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card">
    <div class="card-body">
        <form id="filterForm" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Date From</label>
                <input type="date" class="form-control" name="date_from" 
                       value="<?php echo $filters['date_from']; ?>">
            </div>
            
            <div class="col-md-3">
                <label class="form-label">Date To</label>
                <input type="date" class="form-control" name="date_to" 
                       value="<?php echo $filters['date_to']; ?>">
            </div>
            
            <div class="col-md-3">
                <label class="form-label">Supplier</label>
                <select class="form-select" name="supplier_id">
                    <option value="">All Suppliers</option>
                    <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?php echo $supplier['supplier_id']; ?>"
                            <?php echo $filters['supplier_id'] == $supplier['supplier_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($supplier['supplier_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="resetFilters()">
                        <i class="fas fa-undo"></i> Reset
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Reports Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Report List</span>
        <small class="text-muted"><?php echo number_format($totalReports); ?> records found</small>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="smrTable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>RR Number</th>
                        <th>Supplier</th>
                        <th>Product</th>
                        <th>Qty Processed</th>
                        <th>Natural Ripe</th>
                        <th>BIP</th>
                        <th>Recovery %</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reports)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                No reports found. 
                                <?php if ($this->authService->hasPermission('CREATE_SMR')): ?>
                                    <a href="/reports/smr/create">Create first report</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($report['production_date'])); ?></td>
                                <td>
                                    <a href="/reports/smr/view/<?php echo $report['smr_id']; ?>">
                                        <?php echo htmlspecialchars($report['smr_rr_number']); ?>
                                    </a>
                                </td>
                                <td><?php echo htmlspecialchars($report['supplier_name']); ?></td>
                                <td><?php echo htmlspecialchars($report['product_name'] ?? 'N/A'); ?></td>
                                <td class="text-end">
                                    <?php echo number_format($report['qty_processed_less_rip'], 2); ?>
                                </td>
                                <td class="text-end">
                                    <?php echo number_format($report['natural_ripe_qty'], 2); ?>
                                </td>
                                <td class="text-end">
                                    <?php echo number_format($report['bip_qty'], 2); ?>
                                </td>
                                <td>
                                    <?php 
                                    $recovery = $report['percentage_recovery'];
                                    $badgeClass = $recovery >= 90 ? 'success' : 
                                                 ($recovery >= 70 ? 'warning' : 'danger');
                                    ?>
                                    <span class="badge bg-<?php echo $badgeClass; ?>">
                                        <?php echo number_format($recovery, 2); ?>%
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/reports/smr/view/<?php echo $report['smr_id']; ?>" 
                                           class="btn btn-outline-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if ($this->authService->hasPermission('EDIT_SMR')): ?>
                                            <a href="/reports/smr/edit/<?php echo $report['smr_id']; ?>" 
                                               class="btn btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($this->authService->hasPermission('DELETE_SMR')): ?>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="deleteReport(<?php echo $report['smr_id']; ?>)"
                                                    title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&<?php echo http_build_query($filters); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<script>
// Export report
function exportReport(format) {
    const filters = new URLSearchParams(window.location.search);
    filters.set('format', format);
    window.location.href = '/reports/smr/export?' + filters.toString();
}

// Delete report
function deleteReport(id) {
    if (confirm('Are you sure you want to delete this report? This action cannot be undone.')) {
        fetch('/reports/smr/delete/' + id, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Error deleting report');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the report');
        });
    }
}

// Reset filters
function resetFilters() {
    window.location.href = '/reports/smr';
}

// Initialize DataTable
$(document).ready(function() {
    $('#smrTable').DataTable({
        pageLength: 25,
        order: [[0, 'desc']],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries"
        }
    });
});
</script>

<?php
$content = ob_get_clean();
require_once 'views/layout/main.php';
?>