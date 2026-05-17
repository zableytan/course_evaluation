<?php
$pageTitle = 'MSR Reports - Monthly Summary';
$currentPage = 'msr';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Monthly Summary Reports (MSR)</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">MSR Reports</li>
            </ol>
        </nav>
    </div>
    <?php if ($this->authService->hasPermission('CREATE_MSR')): ?>
        <a href="/reports/msr/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> New Monthly Report
        </a>
    <?php endif; ?>
</div>

<!-- Yearly Summary Cards -->
<?php if ($yearlySummary): ?>
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <small>TOTAL PRODUCED</small>
            <h3><?php echo number_format($yearlySummary['total_produced'] ?? 0, 0); ?> KG</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <small>AVG COST PER KG</small>
            <h3>₱<?php echo number_format($yearlySummary['avg_cost_per_kg'] ?? 0, 2); ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <small>TOTAL COST</small>
            <h3>₱<?php echo number_format($yearlySummary['total_cost'] ?? 0, 0); ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card info">
            <small>FIREWOOD USED</small>
            <h3><?php echo number_format($yearlySummary['total_firewood'] ?? 0, 0); ?> KG</h3>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Year</label>
                <select class="form-select" name="year">
                    <?php for ($y = date('Y'); $y >= 2024; $y--): ?>
                        <option value="<?php echo $y; ?>" <?php echo ($filters['year'] == $y) ? 'selected' : ''; ?>>
                            <?php echo $y; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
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
    <div class="card-header"><i class="fas fa-calendar-alt"></i> Monthly Reports</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>MWB Produced (KG)</th>
                        <th>Total Cost (₱)</th>
                        <th>Cost/KG (₱)</th>
                        <th>Firewood (KG)</th>
                        <th>Firewood/KG</th>
                        <th>Electricity (₱)</th>
                        <th>Labor (₱)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reports)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No monthly reports found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td class="fw-bold">
                                    <?php echo date('F Y', strtotime($report['report_month'])); ?>
                                </td>
                                <td class="text-end"><?php echo number_format($report['mwb_produced_kg'], 2); ?></td>
                                <td class="text-end">₱<?php echo number_format($report['total_cost_php'], 2); ?></td>
                                <td class="text-end fw-bold">
                                    ₱<?php echo number_format($report['cost_per_kg'], 2); ?>
                                </td>
                                <td class="text-end"><?php echo number_format($report['consumption_firewood_kg'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($report['firewood_per_kg'], 2); ?></td>
                                <td class="text-end">₱<?php echo number_format($report['electricity_cost'], 2); ?></td>
                                <td class="text-end">₱<?php echo number_format($report['labor_cost'], 2); ?></td>
                                <td>
                                    <a href="/reports/msr/view/<?php echo $report['msr_id']; ?>" 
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