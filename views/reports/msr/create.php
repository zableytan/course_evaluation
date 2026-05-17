<?php
$pageTitle = 'Create MSR Report';
$currentPage = 'msr';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Create Monthly Summary Report</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/reports/msr">MSR Reports</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>
    <a href="/reports/msr" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-calendar-plus"></i> Monthly Report Details</div>
            <div class="card-body">
                <form id="msrForm" onsubmit="submitForm(event)">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label required">Report Month</label>
                            <input type="month" class="form-control" name="report_month" required 
                                   max="<?php echo date('Y-m'); ?>" value="<?php echo date('Y-m'); ?>">
                        </div>
                    </div>
                    
                    <h5 class="border-bottom pb-2 mb-3">Production Data</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">MWB Produced (KG)</label>
                            <input type="number" class="form-control" name="mwb_produced_kg" 
                                   step="0.01" min="0" value="0.00" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Total Cost (₱)</label>
                            <input type="number" class="form-control" name="total_cost_php" 
                                   step="0.01" min="0" value="0.00" required>
                        </div>
                    </div>
                    
                    <h5 class="border-bottom pb-2 mb-3">Cost Breakdown</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Firewood Consumption (KG)</label>
                            <input type="number" class="form-control" name="consumption_firewood_kg" 
                                   step="0.01" min="0" value="0.00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Electricity Cost (₱)</label>
                            <input type="number" class="form-control" name="electricity_cost" 
                                   step="0.01" min="0" value="0.00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Labor Cost (₱)</label>
                            <input type="number" class="form-control" name="labor_cost" 
                                   step="0.01" min="0" value="0.00">
                        </div>
                    </div>
                    
                    <!-- Calculated Preview -->
                    <div class="alert alert-info">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Cost per KG:</strong>
                                <span id="costPerKg">₱0.00</span>
                            </div>
                            <div class="col-md-6">
                                <strong>Firewood per KG:</strong>
                                <span id="firewoodPerKg">0.00 KG</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea class="form-control" name="remarks" rows="2"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Monthly Report
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-info-circle"></i> MSR Guide</div>
            <div class="card-body">
                <h6>Monthly Summary Report</h6>
                <p class="text-muted small">Consolidates monthly production data with cost analysis.</p>
                
                <h6 class="mt-3">Key Formulas:</h6>
                <div class="bg-light p-2 rounded small">
                    <code>Cost/KG = Total Cost / MWB Produced</code><br>
                    <code>Firewood/KG = Firewood / MWB Produced</code>
                </div>
                
                <div class="alert alert-warning mt-3 small">
                    <i class="fas fa-exclamation-triangle"></i>
                    Only one report per month is allowed.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[type="number"]').forEach(input => {
    input.addEventListener('input', function() {
        const produced = parseFloat(document.querySelector('[name="mwb_produced_kg"]').value) || 0;
        const totalCost = parseFloat(document.querySelector('[name="total_cost_php"]').value) || 0;
        const firewood = parseFloat(document.querySelector('[name="consumption_firewood_kg"]').value) || 0;
        
        const costPerKg = produced > 0 ? (totalCost / produced).toFixed(2) : '0.00';
        const firewoodPerKg = produced > 0 ? (firewood / produced).toFixed(2) : '0.00';
        
        document.getElementById('costPerKg').textContent = '₱' + costPerKg;
        document.getElementById('firewoodPerKg').textContent = firewoodPerKg + ' KG';
    });
});

function submitForm(event) {
    event.preventDefault();
    const form = document.getElementById('msrForm');
    const formData = new FormData(form);
    
    fetch('/reports/msr/store', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/reports/msr';
        } else {
            alert(data.message);
        }
    });
}
</script>