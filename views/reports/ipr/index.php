<?php
$pageTitle = 'IPR Reports - In-Process Rejects';
$currentPage = 'ipr';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">In-Process Reject Reports (IPR)</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">IPR Reports</li>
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
                    <li><a class="dropdown-item" href="?format=excel">Excel</a></li>
                    <li><a class="dropdown-item" href="?format=csv">CSV</a></li>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if ($this->authService->hasPermission('CREATE_IPR')): ?>
            <a href="/reports/ipr/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> New IPR Report
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Summary Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="stat-card danger" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">
            <div class="d-flex justify-content-between">
                <div>
                    <small>TOTAL REJECTION</small>
                    <h3><?php echo number_format($summary['total_rejection'] ?? 0, 2); ?> KG</h3>
                </div>
                <div class="icon"><i class="fas fa-trash"></i></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="d-flex justify-content-between">
                <div>
                    <small>TIBAGINOL</small>
                    <h3><?php echo number_format($summary['total_tibaginol'] ?? 0, 2); ?> KG</h3>
                </div>
                <div class="icon"><i class="fas fa-cut"></i></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card info">
            <div class="d-flex justify-content-between">
                <div>
                    <small>BRUISES</small>
                    <h3><?php echo number_format($summary['total_bruises'] ?? 0, 2); ?> KG</h3>
                </div>
                <div class="icon"><i class="fas fa-hand-paper"></i></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card secondary" style="background: linear-gradient(135deg, #95a5a6, #7f8c8d);">
            <div class="d-flex justify-content-between">
                <div>
                    <small>OVERALL TOTAL</small>
                    <h3><?php echo number_format($summary['overall_total'] ?? 0, 2); ?> KG</h3>
                </div>
                <div class="icon"><i class="fas fa-calculator"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Date From</label>
                <input type="date" class="form-control" name="date_from" value="<?php echo $filters['date_from']; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Date To</label>
                <input type="date" class="form-control" name="date_to" value="<?php echo $filters['date_to']; ?>">
            </div>
            <div class="col-md-4">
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
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="/reports/ipr" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Reports Table -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list"></i> IPR Report List
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Supplier</th>
                        <th>Tibaginol</th>
                        <th>Bruises</th>
                        <th>Waste</th>
                        <th>Piyasot</th>
                        <th>Total Rejection</th>
                        <th>Overall Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reports)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No IPR reports found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($report['production_date'])); ?></td>
                                <td><?php echo htmlspecialchars($report['supplier_name']); ?></td>
                                <td class="text-end"><?php echo number_format($report['tibaginol_kg'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['bruises_kg'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['waste_kg'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['piyasot_kg'], 2); ?></td>
                                <td class="text-end fw-bold text-danger">
                                    <?php echo number_format($report['total_rejection'], 2); ?>
                                </td>
                                <td class="text-end fw-bold">
                                    <?php echo number_format($report['overall_total'], 2); ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/reports/ipr/view/<?php echo $report['ipr_id']; ?>" 
                                           class="btn btn-outline-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if ($this->authService->hasPermission('EDIT_IPR')): ?>
                                            <a href="/reports/ipr/edit/<?php echo $report['ipr_id']; ?>" 
                                               class="btn btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>