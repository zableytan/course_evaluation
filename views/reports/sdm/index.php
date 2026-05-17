<?php
$pageTitle = 'SDM Reports - Supplier Delivery Monitoring';
$currentPage = 'sdm';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Supplier Delivery Monitoring (SDM)</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">SDM Reports</li>
            </ol>
        </nav>
    </div>
    <?php if ($this->authService->hasPermission('CREATE_SDM')): ?>
        <a href="/reports/sdm/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> New Delivery Report
        </a>
    <?php endif; ?>
</div>

<!-- Supplier Performance -->
<div class="card mb-4">
    <div class="card-header"><i class="fas fa-truck"></i> Supplier Delivery Performance</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th>Total</th>
                        <th>On Time</th>
                        <th>Late</th>
                        <th>Partial</th>
                        <th>Cancelled</th>
                        <th>On-Time Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($performance as $perf): 
                        $onTimeRate = $perf['total_deliveries'] > 0 ? 
                            ($perf['on_time'] / $perf['total_deliveries'] * 100) : 0;
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($perf['supplier_name']); ?></td>
                            <td><?php echo $perf['total_deliveries']; ?></td>
                            <td><span class="badge bg-success"><?php echo $perf['on_time']; ?></span></td>
                            <td><span class="badge bg-warning"><?php echo $perf['late']; ?></span></td>
                            <td><span class="badge bg-info"><?php echo $perf['partial']; ?></span></td>
                            <td><span class="badge bg-danger"><?php echo $perf['cancelled']; ?></span></td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-<?php echo $onTimeRate >= 90 ? 'success' : ($onTimeRate >= 70 ? 'warning' : 'danger'); ?>" 
                                         style="width: <?php echo $onTimeRate; ?>%">
                                        <?php echo number_format($onTimeRate, 1); ?>%
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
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
                <label class="form-label">Supplier</label>
                <select class="form-select" name="supplier_id">
                    <option value="">All</option>
                    <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?php echo $supplier['supplier_id']; ?>"
                            <?php echo ($filters['supplier_id'] == $supplier['supplier_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($supplier['supplier_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="">All</option>
                    <option value="ON_TIME" <?php echo ($filters['status'] == 'ON_TIME') ? 'selected' : ''; ?>>On Time</option>
                    <option value="LATE" <?php echo ($filters['status'] == 'LATE') ? 'selected' : ''; ?>>Late</option>
                    <option value="PARTIAL" <?php echo ($filters['status'] == 'PARTIAL') ? 'selected' : ''; ?>>Partial</option>
                    <option value="CANCELLED" <?php echo ($filters['status'] == 'CANCELLED') ? 'selected' : ''; ?>>Cancelled</option>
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

<!-- Delivery Records -->
<div class="card">
    <div class="card-header"><i class="fas fa-list"></i> Delivery Records</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Supplier</th>
                        <th>PO Number</th>
                        <th>Expected</th>
                        <th>Delivered</th>
                        <th>Variance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reports)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No delivery records found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($report['delivery_date'])); ?></td>
                                <td><?php echo htmlspecialchars($report['supplier_name']); ?></td>
                                <td><?php echo htmlspecialchars($report['po_number']); ?></td>
                                <td class="text-end"><?php echo number_format($report['expected_qty'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['delivered_qty'], 2); ?></td>
                                <td class="text-end <?php echo $report['variance_qty'] < 0 ? 'text-danger' : 'text-success'; ?>">
                                    <?php echo number_format($report['variance_qty'], 2); ?>
                                </td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'ON_TIME' => 'success',
                                        'LATE' => 'warning',
                                        'PARTIAL' => 'info',
                                        'CANCELLED' => 'danger'
                                    ];
                                    $color = $statusColors[$report['delivery_status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $color; ?>">
                                        <?php echo ucfirst(strtolower(str_replace('_', ' ', $report['delivery_status']))); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/reports/sdm/view/<?php echo $report['sdm_id']; ?>" 
                                       class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>