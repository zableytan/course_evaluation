<?php
$pageTitle = 'Create DPSI Report';
$currentPage = 'dpsi';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Create DPSI Report</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/reports/dpsi">DPSI Reports</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>
    <a href="/reports/dpsi" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-industry"></i> Daily Production Summary
    </div>
    <div class="card-body">
        <form id="dpsiForm" onsubmit="submitDPSIForm(event)">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            
            <div class="row mb-4">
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
            </div>
            
            <!-- Raw Materials -->
            <h5 class="mb-3 border-bottom pb-2">Raw Materials (KG)</h5>
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Regular RM</label>
                    <input type="number" class="form-control" name="regular_rm_kg" step="0.01" min="0" value="0.00">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ripped</label>
                    <input type="number" class="form-control" name="ripped_kg" step="0.01" min="0" value="0.00">
                </div>
            </div>
            
            <!-- Output Categories -->
            <h5 class="mb-3 border-bottom pb-2">Output Categories (KG)</h5>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">Ribbon</label>
                    <input type="number" class="form-control" name="ribbon" step="0.01" min="0" value="0.00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sauce</label>
                    <input type="number" class="form-control" name="sauce" step="0.01" min="0" value="0.00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Slice</label>
                    <input type="number" class="form-control" name="slice" step="0.01" min="0" value="0.00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Mat/Btn</label>
                    <input type="number" class="form-control" name="mat_btn" step="0.01" min="0" value="0.00">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Class B</label>
                    <input type="number" class="form-control" name="class_b" step="0.01" min="0" value="0.00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">QA Qty</label>
                    <input type="number" class="form-control" name="qa_qty" step="0.01" min="0" value="0.00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Excess New</label>
                    <input type="number" class="form-control" name="excess_new" step="0.01" min="0" value="0.00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Excess Old</label>
                    <input type="number" class="form-control" name="excess_old" step="0.01" min="0" value="0.00">
                </div>
            </div>
            
            <!-- Inventory -->
            <h5 class="mb-3 border-bottom pb-2">Inventory (KG)</h5>
            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label">Beginning Balance</label>
                    <input type="number" class="form-control" name="beginning_balance" step="0.01" min="0" value="0.00">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Daily Receipts</label>
                    <input type="number" class="form-control" name="daily_receipts" step="0.01" min="0" value="0.00">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Daily Outputs</label>
                    <input type="number" class="form-control" name="daily_outputs" step="0.01" min="0" value="0.00">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Remarks</label>
                <textarea class="form-control" name="remarks" rows="2"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save DPSI Report
            </button>
        </form>
    </div>
</div>

<script>
function submitDPSIForm(event) {
    event.preventDefault();
    const form = document.getElementById('dpsiForm');
    const formData = new FormData(form);
    
    fetch('/reports/dpsi/store', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/reports/dpsi';
        } else {
            alert(data.message);
        }
    });
}
</script>