<?php
$pageTitle = 'Create SMR Report';
$currentPage = 'smr';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Create SMR Report</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/reports/smr">SMR Reports</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>
    <a href="/reports/smr" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back to List
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus-circle"></i> Report Details
            </div>
            <div class="card-body">
                <form id="smrForm" onsubmit="submitForm(event)">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Production Date</label>
                            <input type="date" class="form-control" name="production_date" 
                                   id="production_date" required max="<?php echo date('Y-m-d'); ?>"
                                   value="<?php echo date('Y-m-d'); ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label required">RR Number</label>
                            <input type="text" class="form-control" name="smr_rr_number" 
                                   id="smr_rr_number" placeholder="e.g., 19-0913" required>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Supplier</label>
                            <select class="form-select" name="supplier_id" id="supplier_id" required>
                                <option value="">Select Supplier</option>
                                <?php foreach ($suppliers as $supplier): ?>
                                    <option value="<?php echo $supplier['supplier_id']; ?>">
                                        <?php echo htmlspecialchars($supplier['supplier_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Product</label>
                            <select class="form-select" name="product_id" id="product_id">
                                <option value="">Select Product (Optional)</option>
                                <?php foreach ($products as $product): ?>
                                    <option value="<?php echo $product['product_id']; ?>">
                                        <?php echo htmlspecialchars($product['product_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label required">Quantity Processed (KG)</label>
                            <input type="number" class="form-control" name="qty_processed_less_rip" 
                                   id="qty_processed_less_rip" step="0.01" min="0.01" required
                                   placeholder="0.00" onchange="calculatePreview()">
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Natural Ripe (KG)</label>
                            <input type="number" class="form-control" name="natural_ripe_qty" 
                                   id="natural_ripe_qty" step="0.01" min="0" value="0.00"
                                   onchange="calculatePreview()">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">BIP (KG)</label>
                            <input type="number" class="form-control" name="bip_qty" 
                                   id="bip_qty" step="0.01" min="0" value="0.00"
                                   onchange="calculatePreview()">
                        </div>
                    </div>
                    
                    <!-- Recovery Preview -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="alert alert-info" id="recoveryPreview" style="display:none;">
                                <i class="fas fa-calculator"></i> 
                                <strong>Estimated Recovery:</strong> 
                                <span id="recoveryValue">0.00%</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea class="form-control" name="remarks" id="remarks" 
                                  rows="3" placeholder="Optional remarks..."></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <a href="/reports/smr" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save"></i> Save Report
                        </button>
                    </div>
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
                <h6>Supplier Monitoring Report (SMR)</h6>
                <p class="text-muted small">
                    The SMR tracks raw material received from suppliers and calculates 
                    the recovery percentage after processing.
                </p>
                
                <h6 class="mt-3">Recovery Formula:</h6>
                <div class="bg-light p-3 rounded small">
                    <code>
                        Recovery % = ((Qty Processed - Natural Ripe - BIP) / Qty Processed) × 100
                    </code>
                </div>
                
                <h6 class="mt-3">Tips:</h6>
                <ul class="small text-muted">
                    <li>Production date cannot be in the future</li>
                    <li>RR Number must be unique</li>
                    <li>All quantities should be in kilograms (KG)</li>
                    <li>Recovery percentage is calculated automatically</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function calculatePreview() {
    const qtyProcessed = parseFloat(document.getElementById('qty_processed_less_rip').value) || 0;
    const naturalRipe = parseFloat(document.getElementById('natural_ripe_qty').value) || 0;
    const bip = parseFloat(document.getElementById('bip_qty').value) || 0;
    
    const preview = document.getElementById('recoveryPreview');
    const value = document.getElementById('recoveryValue');
    
    if (qtyProcessed > 0) {
        const recovery = ((qtyProcessed - naturalRipe - bip) / qtyProcessed) * 100;
        value.textContent = recovery.toFixed(2) + '%';
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
}

function submitForm(event) {
    event.preventDefault();
    
    const form = document.getElementById('smrForm');
    const submitBtn = document.getElementById('submitBtn');
    const formData = new FormData(form);
    
    // Disable button
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    
    // Clear previous errors
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    
    fetch('/reports/smr/store', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Redirect to view page
            window.location.href = '/reports/smr/view/' + data.data.report_id;
        } else {
            // Show errors
            if (data.data && data.data.errors) {
                data.data.errors.forEach(error => {
                    // Find the relevant field and show error
                    const fieldMap = {
                        'Production Date': 'production_date',
                        'RR Number': 'smr_rr_number',
                        'Supplier': 'supplier_id',
                        'Quantity Processed': 'qty_processed_less_rip',
                        'Natural Ripe Quantity': 'natural_ripe_qty',
                        'BIP Quantity': 'bip_qty'
                    };
                    
                    for (const [key, value] of Object.entries(fieldMap)) {
                        if (error.includes(key)) {
                            const el = document.getElementById(value);
                            if (el) {
                                el.classList.add('is-invalid');
                                el.nextElementSibling.textContent = error;
                            }
                        }
                    }
                });
            }
            
            alert(data.message || 'Error creating report');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while saving the report');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save"></i> Save Report';
    });
}
</script>

<style>
.form-label.required:after {
    content: " *";
    color: red;
}
</style>

<?php
$content = ob_get_clean();
require_once 'views/layout/main.php';
?>