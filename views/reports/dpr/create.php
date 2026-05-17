<?php
$pageTitle = 'Create DPR Report';
$currentPage = 'dpr';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Create Daily Production Report</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/reports/dpr">DPR Reports</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>
    <a href="/reports/dpr" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-clipboard-list"></i> Production Details
            </div>
            <div class="card-body">
                <form id="dprForm" onsubmit="submitForm(event)">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label required">Production Date</label>
                            <input type="date" class="form-control" name="production_date" required 
                                   max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required">Shift</label>
                            <select class="form-select" name="shift" required>
                                <option value="Day">Day Shift</option>
                                <option value="Night">Night Shift</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Product</label>
                            <select class="form-select" name="product_id">
                                <option value="">Select Product</option>
                                <?php foreach ($products as $product): ?>
                                    <option value="<?php echo $product['product_id']; ?>">
                                        <?php echo htmlspecialchars($product['product_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Pieces</label>
                            <input type="number" class="form-control" name="pieces" min="0" value="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Cases</label>
                            <input type="number" class="form-control" name="cases" step="0.01" min="0" value="0.00">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Rejections (KG)</label>
                            <input type="number" class="form-control" name="rejections" step="0.01" min="0" value="0.00">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Total KG</label>
                            <input type="number" class="form-control" name="total_kg" step="0.01" min="0" value="0.00">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Production Line</label>
                            <input type="text" class="form-control" name="production_line" 
                                   placeholder="e.g., Line 1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Operator Name</label>
                            <input type="text" class="form-control" name="operator_name" 
                                   placeholder="Operator name">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Start Time</label>
                            <input type="time" class="form-control" name="start_time">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">End Time</label>
                            <input type="time" class="form-control" name="end_time">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Downtime (Min)</label>
                            <input type="number" class="form-control" name="downtime_minutes" min="0" value="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Efficiency %</label>
                            <input type="number" class="form-control" name="efficiency_rate" 
                                   step="0.01" min="0" max="100" value="0">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea class="form-control" name="remarks" rows="2"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save DPR Report
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-info-circle"></i> DPR Guide</div>
            <div class="card-body">
                <p class="small text-muted">
                    The Daily Production Report tracks output per shift including pieces, 
                    cases, rejections, and efficiency metrics.
                </p>
                <h6>Key Metrics:</h6>
                <ul class="small">
                    <li><strong>Pieces:</strong> Total units produced</li>
                    <li><strong>Cases:</strong> Number of cases packed</li>
                    <li><strong>Efficiency:</strong> Production efficiency rate</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function submitForm(event) {
    event.preventDefault();
    const form = document.getElementById('dprForm');
    const formData = new FormData(form);
    
    fetch('/reports/dpr/store', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/reports/dpr';
        } else {
            alert(data.message);
        }
    });
}
</script>