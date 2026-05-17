<?php
$pageTitle = 'DPRR Reports - Piece Rate';
$currentPage = 'dprr';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Daily Piece Rate Reports (DPRR)</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">DPRR Reports</li>
            </ol>
        </nav>
    </div>
    <?php if ($this->authService->hasPermission('CREATE_DPRR')): ?>
        <a href="/reports/dprr/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> New DPRR Report
        </a>
    <?php endif; ?>
</div>

<div class="row">
    <!-- Worker Summary Cards -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-users"></i> Worker Summary (Period)</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Worker</th>
                                <th>Days Worked</th>
                                <th>Total Cases</th>
                                <th>Total Pay</th>
                                <th>Avg Daily</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($workerSummary as $worker): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($worker['worker_name']); ?></td>
                                    <td><?php echo $worker['work_days']; ?></td>
                                    <td><?php echo number_format($worker['total_cases'], 2); ?></td>
                                    <td class="fw-bold">₱<?php echo number_format($worker['total_compensation'], 2); ?></td>
                                    <td>₱<?php echo number_format($worker['avg_daily_pay'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-filter"></i> Filters</div>
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Date From</label>
                        <input type="date" class="form-control" name="date_from" value="<?php echo $filters['date_from']; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date To</label>
                        <input type="date" class="form-control" name="date_to" value="<?php echo $filters['date_to']; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Worker</label>
                        <input type="text" class="form-control" name="worker_name" placeholder="Search worker..." 
                               value="<?php echo htmlspecialchars($filters['worker_name']); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Reports Table -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list"></i> Piece Rate Report List
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Worker</th>
                        <th>Product</th>
                        <th>Cases</th>
                        <th>Case Price</th>
                        <th>Scess</th>
                        <th>QA Rejection</th>
                        <th>Old Packs</th>
                        <th>Total Pay</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reports)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                No DPRR reports found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($report['production_date'])); ?></td>
                                <td><?php echo htmlspecialchars($report['worker_name']); ?></td>
                                <td><?php echo htmlspecialchars($report['product_name'] ?? 'N/A'); ?></td>
                                <td class="text-end"><?php echo number_format($report['cases'], 2); ?></td>
                                <td class="text-end">₱<?php echo number_format($report['case_price'], 2); ?></td>
                                <td class="text-end">₱<?php echo number_format($report['scess_packing'], 2); ?></td>
                                <td class="text-end text-danger">-₱<?php echo number_format($report['qa_rejection'], 2); ?></td>
                                <td class="text-end">₱<?php echo number_format($report['old_packs'], 2); ?></td>
                                <td class="text-end fw-bold text-success">
                                    ₱<?php echo number_format($report['total_compensation'], 2); ?>
                                </td>
                                <td>
                                    <a href="/reports/dprr/view/<?php echo $report['dprr_id']; ?>" 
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