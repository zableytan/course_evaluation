<?php
$pageTitle = 'Create SDM Report';
$currentPage = 'sdm';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Create Delivery Report</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/reports/sdm">SDM Reports</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>
    <a href="/reports/sdm" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-truck-loading"></i> Delivery Details</div>
            <div class="card-body">
                <form id="sdmForm" onsubmit="submitForm(event)">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Delivery Date</label>
                            <input type="date" class="form-control" name="delivery_date" required 
                                   max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Supplier</label>
                            <select class="form-select" name="supplier_id" required>
                                <option value="">Select Supplier</option>
                                <?php foreach ($suppliers as $supplier): ?>
                                    <option value="<?php echo $supplier['supplier_id']; ?>">
                                        <?php echo htmlspecialchars($supplier['supplier_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">PO Number</label>
                            <input type="text" class="form-control" name="po_number" placeholder="Optional">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required">Expected Qty (KG)</label>
                            <input type="number" class="form-control" name="expected_qty" step="0.01" min="0" 
                                   value="0.00" required onchange="calculateVariance()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required">Delivered Qty (KG)</label>
                            <input type="number" class="form-control" name="delivered_qty" step="0.01" min="0" 
                                   value="0.00" required onchange="calculateVariance()">
                        </div>
                    </div>
                    
                    <!-- Variance Display -->
                    <div class="alert" id="varianceAlert" style="display:none;">
                        <strong>Variance:</strong> <span id="varianceValue">0.00 KG</span>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Delivery Status</label>
                            <select class="form-select" name="delivery_status" required onchange="updateStatusColor()">
                                <option value="ON_TIME">On Time</option>
                                <option value="LATE">Late</option>
                                <option value="PARTIAL">Partial</option>
                                <option value="CANCELLED">Cancelled</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea class="form-control" name="remarks" rows="2"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Delivery Report
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function calculateVariance() {
    const expected = parseFloat(document.querySelector('[name="expected_qty"]').value) || 0;
    const delivered = parseFloat(document.querySelector('[name="delivered_qty"]').value) || 0;
    const variance = delivered - expected;
    
    const alert = document.getElementById('varianceAlert');
    const value = document.getElementById('varianceValue');
    
    alert.style.display = 'block';
    value.textContent = variance.toFixed(2) + ' KG';
    
    if (variance >= 0) {
        alert.className = 'alert alert-success';
    } else {
        alert.className = 'alert alert-danger';
    }
}

function submitForm(event) {
    event.preventDefault();
    const form = document.getElementById('sdmForm');
    const formData = new FormData(form);
    
    fetch('/reports/sdm/store', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/reports/sdm';
        } else {
            alert(data.message);
        }
    });
}
</script>