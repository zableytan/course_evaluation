<?php
$pageTitle = 'DPSI Reports - Daily Production Summary';
$currentPage = 'dpsi';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Daily Production Summary & Inventory (DPSI)</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">DPSI Reports</li>
            </ol>
        </nav>
    </div>
    <?php if ($this->authService->hasPermission('CREATE_DPSI')): ?>
        <a href="/reports/dpsi/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> New DPSI Report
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
            <div class="col-md-3">
                <label class="form-label">Shift</label>
                <select class="form-select" name="shift">
                    <option value="">All Shifts</option>
                    <option value="Day" <?php echo ($filters['shift'] == 'Day') ? 'selected' : ''; ?>>Day</option>
                    <option value="Night" <?php echo ($filters['shift'] == 'Night') ? 'selected' : ''; ?>>Night</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reports Table -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-chart-bar"></i> Production Summary List
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th rowspan="2">Date</th>
                        <th rowspan="2">Shift</th>
                        <th colspan="2" class="text-center">Raw Material</th>
                        <th colspan="4" class="text-center">Output</th>
                        <th rowspan="2">Ending Balance</th>
                        <th rowspan="2">Actions</th>
                    </tr>
                    <tr>
                        <th>Regular</th>
                        <th>Ripped</th>
                        <th>Ribbon</th>
                        <th>Sauce</th>
                        <th>Slice</th>
                        <th>Other</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reports)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                No DPSI reports found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($report['production_date'])); ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($report['shift']); ?></span></td>
                                <td class="text-end"><?php echo number_format($report['regular_rm_kg'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['ripped_kg'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['ribbon'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['sauce'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['slice'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['mat_btn'] + $report['class_b'], 2); ?></td>
                                <td class="text-end fw-bold">
                                    <?php echo number_format($report['ending_balance'], 2); ?>
                                </td>
                                <td>
                                    <a href="/reports/dpsi/view/<?php echo $report['dpsi_id']; ?>" 
                                       class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>