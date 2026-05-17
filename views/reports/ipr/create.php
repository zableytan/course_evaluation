<?php
$pageTitle = 'Create IPR Report';
$currentPage = 'ipr';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Create IPR Report</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/reports/ipr">IPR Reports</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>
    <a href="/reports/ipr" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-exclamation-triangle"></i> Rejection Details
            </div>
            <div class="card-body">
                <form id="iprForm" onsubmit="submitIPRForm(event)">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Production Date</label>
                            <input type="date" class="form-control" name="production_date" required 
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
                        <div class="col-md-6">
                            <label class="form-label">Product</label>
                            <select class="form-select" name="product_id">
                                <option value="">Select Product (Optional)</option>
                                <?php foreach ($products as $product): ?>
                                    <option value="<?php echo $product['product_id']; ?>">
                                        <?php echo htmlspecialchars($product['product_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <h6 class="mt-4 mb-3">Rejection Quantities (KG)</h6>
                    
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Tibaginol</label>
                            <input type="number" class="form-control" name="tibaginol_kg" 
                                   step="0.01" min="0" value="0.00" onchange="calculateTotals()">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Bruises</label>
                            <input type="number" class="form-control" name="bruises_kg" 
                                   step="0.01" min="0" value="0.00" onchange="calculateTotals()">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Waste</label>
                            <input type="number" class="form-control" name="waste_kg" 
                                   step="0.01" min="0" value="0.00" onchange="calculateTotals()">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Piyasot</label>
                            <input type="number" class="form-control" name="piyasot_kg" 
                                   step="0.01" min="0" value="0.00" onchange="calculateTotals()">
                        </div>
                    </div>
                    
                    <!-- Calculated Totals -->
                    <div class="alert alert-warning">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Total Rejection:</strong>
                                <span id="totalRejection" class="ms-2">0.00 KG</span>
                                <br>
                                <small class="text-muted">Tibaginol + Bruises + Waste</small>
                            </div>
                            <div class="col-md-6">
                                <strong>Overall Total:</strong>
                                <span id="overallTotal" class="ms-2">0.00 KG</span>
                                <br>
                                <small class="text-muted">Total Rejection + Piyasot</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea class="form-control" name="remarks" rows="3" 
                                  placeholder="Optional remarks..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Report
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Information
            </div>
            <div class="card-body">
                <h6>IPR (In-Process Reject)</h6>
                <p class="text-muted small">Records all types of rejection during processing.</p>
                
                <h6 class="mt-3">Rejection Types:</h6>
                <ul class="small">
                    <li><strong>Tibaginol:</strong> Trimmed/defective parts</li>
                    <li><strong>Bruises:</strong> Damaged/bruised portions</li>
                    <li><strong>Waste:</strong> General waste material</li>
                    <li><strong>Piyasot:</strong> Additional reject category</li>
                </ul>
                
                <h6 class="mt-3">Formulas:</h6>
                <div class="bg-light p-2 rounded small">
                    <code>Total Rejection = Tibaginol + Bruises + Waste</code><br>
                    <code>Overall Total = Total Rejection + Piyasot</code>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function calculateTotals() {
    const tibaginol = parseFloat(document.querySelector('[name="tibaginol_kg"]').value) || 0;
    const bruises = parseFloat(document.querySelector('[name="bruises_kg"]').value) || 0;
    const waste = parseFloat(document.querySelector('[name="waste_kg"]').value) || 0;
    const piyasot = parseFloat(document.querySelector('[name="piyasot_kg"]').value) || 0;
    
    const totalRejection = tibaginol + bruises + waste;
    const overallTotal = totalRejection + piyasot;
    
    document.getElementById('totalRejection').textContent = totalRejection.toFixed(2) + ' KG';
    document.getElementById('overallTotal').textContent = overallTotal.toFixed(2) + ' KG';
}

function submitIPRForm(event) {
    event.preventDefault();
    
    const form = document.getElementById('iprForm');
    const formData = new FormData(form);
    
    fetch('/reports/ipr/store', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/reports/ipr/view/' + data.data.report_id;
        } else {
            alert(data.message || 'Error creating report');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}
</script>