<?php
$pageTitle = 'View SMR Report - ' . htmlspecialchars($report['smr_rr_number']);
$currentPage = 'smr';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">SMR Report Details</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/reports/smr">SMR Reports</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($report['smr_rr_number']); ?></li>
            </ol>
        </nav>
    </div>
    <div>
        <?php if ($this->authService->hasPermission('EDIT_SMR')): ?>
            <a href="/reports/smr/edit/<?php echo $report['smr_id']; ?>" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
        <?php endif; ?>
        <a href="/reports/smr" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Report Details -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-file-alt"></i> Report Information
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Production Date</label>
                        <p class="fw-bold">
                            <?php echo date('F d, Y', strtotime($report['production_date'])); ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">RR Number</label>
                        <p class="fw-bold"><?php echo htmlspecialchars($report['smr_rr_number']); ?></p>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Supplier</label>
                        <p class="fw-bold"><?php echo htmlspecialchars($report['supplier_name']); ?></p>
                        <?php if (isset($report['supplier_code'])): ?>
                            <small class="text-muted">Code: <?php echo htmlspecialchars($report['supplier_code']); ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Product</label>
                        <p class="fw-bold">
                            <?php echo htmlspecialchars($report['product_name'] ?? 'N/A'); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quantity Details -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-weight"></i> Quantity Details
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <td width="40%">Quantity Processed (Less Ripe)</td>
                            <td class="text-end fw-bold">
                                <?php echo number_format($report['qty_processed_less_rip'], 2); ?> KG
                            </td>
                        </tr>
                        <tr>
                            <td>Natural Ripe</td>
                            <td class="text-end">
                                <?php echo number_format($report['natural_ripe_qty'], 2); ?> KG
                            </td>
                        </tr>
                        <tr>
                            <td>BIP</td>
                            <td class="text-end">
                                <?php echo number_format($report['bip_qty'], 2); ?> KG
                            </td>
                        </tr>
                        <tr class="table-info">
                            <td><strong>Recovery Percentage</strong></td>
                            <td class="text-end">
                                <h4 class="mb-0">
                                    <?php 
                                    $recovery = $report['percentage_recovery'];
                                    $color = $recovery >= 90 ? 'text-success' : 
                                            ($recovery >= 70 ? 'text-warning' : 'text-danger');
                                    ?>
                                    <span class="<?php echo $color; ?>">
                                        <?php echo number_format($recovery, 2); ?>%
                                    </span>
                                </h4>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Remarks -->
        <?php if (!empty($report['remarks'])): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-comment"></i> Remarks
                </div>
                <div class="card-body">
                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($report['remarks'])); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="col-md-4">
        <!-- Recovery Gauge -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-pie"></i> Recovery Rate
            </div>
            <div class="card-body text-center">
                <canvas id="recoveryGauge" width="200" height="200"></canvas>
                <h4 class="mt-3">
                    <?php echo number_format($report['percentage_recovery'], 2); ?>%
                </h4>
                <?php if ($report['percentage_recovery'] >= 90): ?>
                    <span class="badge bg-success">Excellent</span>
                <?php elseif ($report['percentage_recovery'] >= 70): ?>
                    <span class="badge bg-warning">Average</span>
                <?php else: ?>
                    <span class="badge bg-danger">Below Target</span>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Metadata -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Record Information
            </div>
            <div class="card-body">
                <small class="text-muted">Created By:</small>
                <p><?php echo htmlspecialchars($report['created_by_name'] ?? 'System'); ?></p>
                
                <small class="text-muted">Created At:</small>
                <p><?php echo date('M d, Y H:i:s', strtotime($report['created_at'])); ?></p>
                
                <?php if ($report['updated_at'] != $report['created_at']): ?>
                    <small class="text-muted">Last Updated:</small>
                    <p><?php echo date('M d, Y H:i:s', strtotime($report['updated_at'])); ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Audit History -->
        <?php if (!empty($history)): ?>
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-history"></i> Audit History
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <?php foreach (array_slice($history, 0, 5) as $entry): ?>
                            <div class="mb-3 pb-3 border-bottom">
                                <small class="text-muted">
                                    <?php echo date('M d, H:i', strtotime($entry['created_at'])); ?>
                                </small>
                                <br>
                                <span class="badge bg-<?php 
                                    echo $entry['action'] == 'CREATE' ? 'success' : 
                                        ($entry['action'] == 'UPDATE' ? 'warning' : 'danger'); 
                                ?>">
                                    <?php echo $entry['action']; ?>
                                </span>
                                <small>by <?php echo htmlspecialchars($entry['username'] ?? 'System'); ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Recovery Gauge Chart
const ctx = document.getElementById('recoveryGauge').getContext('2d');
const recovery = <?php echo $report['percentage_recovery']; ?>;

new Chart(ctx, {
    type: 'doughnut',
    data: {
        datasets: [{
            data: [recovery, 100 - recovery],
            backgroundColor: [
                recovery >= 90 ? '#27ae60' : (recovery >= 70 ? '#f39c12' : '#e74c3c'),
                '#ecf0f1'
            ],
            borderWidth: 0
        }]
    },
    options: {
        cutout: '70%',
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { enabled: false }
        }
    }
});
</script>

<?php
$content = ob_get_clean();
require_once 'views/layout/main.php';
?>