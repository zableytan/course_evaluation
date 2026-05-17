<?php
$pageTitle = 'MIB Reports - Material Inventory Balance';
$currentPage = 'mib';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Material Inventory Balance (MIB)</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">MIB Reports</li>
            </ol>
        </nav>
    </div>
    <?php if ($this->authService->hasPermission('CREATE_MIB')): ?>
        <a href="/reports/mib/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> New MIB Report
        </a>
    <?php endif; ?>
</div>

<!-- Current Inventory Status -->
<?php if ($currentInventory): ?>
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <small>TOTAL RECEIVED</small>
            <h3><?php echo number_format($currentInventory['total_received'], 2); ?></h3>
            <small>KG as of <?php echo date('M d', strtotime($currentInventory['date'])); ?></small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <small>TOTAL ON HAND</small>
            <h3><?php echo number_format($currentInventory['total_on_hand'], 2); ?></h3>
            <small>KG</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <small>CONSUMED</small>
            <h3><?php echo number_format($currentInventory['total_consumed'], 2); ?></h3>
            <small>KG</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card info">
            <small>ENDING BALANCE</small>
            <h3><?php echo number_format($currentInventory['ending_balance'], 2); ?></h3>
            <small>KG | Forecast: <?php echo number_format($currentInventory['forecast_next_day'], 2); ?> KG</small>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Inventory Trend Chart -->
<div class="card mb-4">
    <div class="card-header"><i class="fas fa-chart-line"></i> Inventory Trend (30 Days)</div>
    <div class="card-body">
        <canvas id="inventoryTrendChart" height="100"></canvas>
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
    <div class="card-header"><i class="fas fa-boxes"></i> Inventory Records</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th rowspan="2">Date</th>
                        <th colspan="3" class="text-center">Received</th>
                        <th rowspan="2">Carry Over</th>
                        <th colspan="2" class="text-center">Consumed</th>
                        <th rowspan="2">Ending Balance</th>
                        <th rowspan="2">Forecast</th>
                        <th rowspan="2">Actions</th>
                    </tr>
                    <tr>
                        <th>Green</th>
                        <th>Regular</th>
                        <th>Class B</th>
                        <th>Ripe Proc.</th>
                        <th>Nat 2</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reports)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No records found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($report['report_date'])); ?></td>
                                <td class="text-end"><?php echo number_format($report['green_cardava'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['regular_rm'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['class_b'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['add_carry_over'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['less_ripe_processed'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['less_ripe_nat_2'], 2); ?></td>
                                <td class="text-end fw-bold"><?php echo number_format($report['ending_balance'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['forecast_next_day'], 2); ?></td>
                                <td>
                                    <a href="/reports/mib/view/<?php echo $report['mib_id']; ?>" 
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

<script>
// Inventory Trend Chart
const trendCtx = document.getElementById('inventoryTrendChart').getContext('2d');
const trendData = <?php echo json_encode($trendData); ?>;

new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: trendData.map(d => d.report_date),
        datasets: [{
            label: 'Received',
            data: trendData.map(d => d.total_received),
            borderColor: '#27ae60',
            tension: 0.3
        }, {
            label: 'Consumed',
            data: trendData.map(d => d.total_consumed),
            borderColor: '#e74c3c',
            tension: 0.3
        }, {
            label: 'Ending Balance',
            data: trendData.map(d => d.ending_balance),
            borderColor: '#3498db',
            borderWidth: 2,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: {
            y: { title: { display: true, text: 'KG' } }
        }
    }
});
</script>