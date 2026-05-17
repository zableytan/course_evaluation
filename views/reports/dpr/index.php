<?php
$pageTitle = 'DPR Reports - Daily Production';
$currentPage = 'dpr';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Daily Production Reports (DPR)</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">DPR Reports</li>
            </ol>
        </nav>
    </div>
    <?php if ($this->authService->hasPermission('CREATE_DPR')): ?>
        <a href="/reports/dpr/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> New DPR Report
        </a>
    <?php endif; ?>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Date From</label>
                <input type="date" class="form-control" name="date_from" value="<?php echo $filters['date_from']; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date To</label>
                <input type="date" class="form-control" name="date_to" value="<?php echo $filters['date_to']; ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Shift</label>
                <select class="form-select" name="shift">
                    <option value="">All</option>
                    <option value="Day" <?php echo ($filters['shift'] == 'Day') ? 'selected' : ''; ?>>Day</option>
                    <option value="Night" <?php echo ($filters['shift'] == 'Night') ? 'selected' : ''; ?>>Night</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Product</label>
                <select class="form-select" name="product_id">
                    <option value="">All</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?php echo $product['product_id']; ?>"
                            <?php echo ($filters['product_id'] == $product['product_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($product['product_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block w-100">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reports Table -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list"></i> Production Report List
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Shift</th>
                        <th>Product</th>
                        <th>Pieces</th>
                        <th>Cases</th>
                        <th>Rejections</th>
                        <th>Total KG</th>
                        <th>Line</th>
                        <th>Efficiency</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reports)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                No DPR reports found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($report['production_date'])); ?></td>
                                <td><span class="badge bg-secondary"><?php echo $report['shift']; ?></span></td>
                                <td><?php echo htmlspecialchars($report['product_name'] ?? 'N/A'); ?></td>
                                <td class="text-end"><?php echo number_format($report['pieces']); ?></td>
                                <td class="text-end"><?php echo number_format($report['cases'], 2); ?></td>
                                <td class="text-end text-danger"><?php echo number_format($report['rejections'], 2); ?></td>
                                <td class="text-end fw-bold"><?php echo number_format($report['total_kg'], 2); ?></td>
                                <td><?php echo htmlspecialchars($report['production_line']); ?></td>
                                <td>
                                    <?php $eff = $report['efficiency_rate']; ?>
                                    <span class="badge bg-<?php echo $eff >= 90 ? 'success' : ($eff >= 70 ? 'warning' : 'danger'); ?>">
                                        <?php echo number_format($eff, 1); ?>%
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/reports/dpr/view/<?php echo $report['dpr_id']; ?>" 
                                           class="btn btn-outline-info"><i class="fas fa-eye"></i></a>
                                        <?php if ($this->authService->hasPermission('EDIT_DPR')): ?>
                                            <a href="/reports/dpr/edit/<?php echo $report['dpr_id']; ?>" 
                                               class="btn btn-outline-primary"><i class="fas fa-edit"></i></a>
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