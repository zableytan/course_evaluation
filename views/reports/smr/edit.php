<?php
$pageTitle = 'Edit SMR Report - ' . htmlspecialchars($report['smr_rr_number']);
$currentPage = 'smr';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Edit SMR Report</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/reports/smr">SMR Reports</a></li>
                <li class="breadcrumb-item">
                    <a href="/reports/smr/view/<?php echo $report['smr_id']; ?>">
                        <?php echo htmlspecialchars($report['smr_rr_number']); ?>
                    </a>
                </li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="/reports/smr/view/<?php echo $report['smr_id']; ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to View
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Edit Report Details
            </div>
            <div class="card-body">
                <form id="smrEditForm" onsubmit="submitEditForm(event)">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    <input type="hidden" name="report_id" value="<?php echo $report['smr_id']; ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Production Date</label>
                            <input type="date" class="form-control" name="production_date" 
                                   id="production_date" required max="<?php echo date('Y-m-d'); ?>"
                                   value="<?php echo $report['production_date']; ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label required">RR Number</label>
                            <input type="text" class="form-control" name="smr_rr_number" 
                                   id="smr_rr_number" required
                                   value="<?php echo htmlspecialchars($report['smr_rr_number']); ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Supplier</label>
                            <select class="form-select" name="supplier_id" id="supplier_id" required>
                                <option value="">Select Supplier</option>
                                <?php foreach ($suppliers as $supplier): ?>
                                    <option value="<?php echo $supplier['supplier_id']; ?>"
                                        <?php echo $report['supplier_id'] == $supplier['supplier_id'] ? 'selected' : ''; ?>>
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
                                    <option value="<?php echo $product['product_id']; ?>"
                                        <?php echo $report['product_id'] == $product['product_id'] ? 'selected' : ''; ?>>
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
                                   value="<?php echo $report['qty_processed_less_rip']; ?>"
                                   onchange="calculateEditPreview()">
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Natural Ripe (KG)</label>
                            <input type="number" class="form-control" name="natural_ripe_qty" 
                                   id="natural_ripe_qty" step="0.01" min="0"
                                   value="<?php echo $report['natural_ripe_qty']; ?>"
                                   onchange="calculateEditPreview()">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">BIP (KG)</label>
                            <input type="number" class="form-control" name="bip_qty" 
                                   id="bip_qty" step="0.01" min="0"
                                   value="<?php echo $report['bip_qty']; ?>"
                                   onchange="calculateEditPreview()">
                        </div>
                    </div>
                    
                    <!-- Recovery Preview -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <i class="fas fa-calculator"></i> 
                                        <strong>Estimated Recovery:</strong>
                                        <span id="recoveryValue" class="h4 ms-2">
                                            <?php echo number_format($report['percentage_recovery'], 2); ?>%
                                        </span>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted">
                                            Current: <?php echo number_format($report['percentage_recovery'], 2); ?>%
                                        </small>
                                        <br>
                                        <small id="recoveryChange" class="text-warning"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea class="form-control" name="remarks" id="remarks" 
                                  rows="3"><?php echo htmlspecialchars($report['remarks'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <a href="/reports/smr/view/<?php echo $report['smr_id']; ?>" 
                           class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save"></i> Update Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Change Comparison -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-balance-scale"></i> Change Comparison
            </div>
            <div class="card-body">
                <table class="table table-sm" id="comparisonTable">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th>Original</th>
                            <th>New</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Qty Processed</td>
                            <td class="original-qty">
                                <?php echo number_format($report['qty_processed_less_rip'], 2); ?>
                            </td>
                            <td class="new-qty" id="newQtyProcessed">-</td>
                        </tr>
                        <tr>
                            <td>Natural Ripe</td>
                            <td class="original-qty">
                                <?php echo number_format($report['natural_ripe_qty'], 2); ?>
                            </td>
                            <td class="new-qty" id="newNaturalRipe">-</td>
                        </tr>
                        <tr>
                            <td>BIP</td>
                            <td class="original-qty">
                                <?php echo number_format($report['bip_qty'], 2); ?>
                            </td>
                            <td class="new-qty" id="newBip">-</td>
                        </tr>
                        <tr class="table-info">
                            <td><strong>Recovery %</strong></td>
                            <td>
                                <strong>
                                    <?php echo number_format($report['percentage_recovery'], 2); ?>%
                                </strong>
                            </td>
                            <td>
                                <strong id="newRecovery">-</strong>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Audit History -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-history"></i> Recent Changes
            </div>
            <div class="card-body">
                <?php if (empty($history)): ?>
                    <p class="text-muted text-center">No changes recorded</p>
                <?php else: ?>
                    <?php foreach (array_slice($history, 0, 5) as $entry): ?>
                        <div class="mb-2 pb-2 border-bottom">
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Store original values
const originalValues = {
    qtyProcessed: <?php echo $report['qty_processed_less_rip']; ?>,
    naturalRipe: <?php echo $report['natural_ripe_qty']; ?>,
    bip: <?php echo $report['bip_qty']; ?>,
    recovery: <?php echo $report['percentage_recovery']; ?>
};

function calculateEditPreview() {
    const qtyProcessed = parseFloat(document.getElementById('qty_processed_less_rip').value) || 0;
    const naturalRipe = parseFloat(document.getElementById('natural_ripe_qty').value) || 0;
    const bip = parseFloat(document.getElementById('bip_qty').value) || 0;
    
    let recovery = 0;
    if (qtyProcessed > 0) {
        recovery = ((qtyProcessed - naturalRipe - bip) / qtyProcessed) * 100;
    }
    
    // Update preview
    document.getElementById('recoveryValue').textContent = recovery.toFixed(2) + '%';
    
    // Update comparison table
    document.getElementById('newQtyProcessed').textContent = qtyProcessed.toFixed(2);
    document.getElementById('newNaturalRipe').textContent = naturalRipe.toFixed(2);
    document.getElementById('newBip').textContent = bip.toFixed(2);
    document.getElementById('newRecovery').textContent = recovery.toFixed(2) + '%';
    
    // Show change indicator
    const changeEl = document.getElementById('recoveryChange');
    const diff = recovery - originalValues.recovery;
    
    if (diff > 0) {
        changeEl.innerHTML = '<i class="fas fa-arrow-up text-success"></i> ' + 
                           'Increase of ' + Math.abs(diff).toFixed(2) + '%';
        changeEl.className = 'text-success';
    } else if (diff < 0) {
        changeEl.innerHTML = '<i class="fas fa-arrow-down text-danger"></i> ' + 
                           'Decrease of ' + Math.abs(diff).toFixed(2) + '%';
        changeEl.className = 'text-danger';
    } else {
        changeEl.innerHTML = 'No change in recovery percentage';
        changeEl.className = 'text-muted';
    }
    
    // Highlight changed values
    document.querySelectorAll('.new-qty').forEach(el => {
        const fieldName = el.id.replace('new', '').toLowerCase();
        const originalKey = fieldName === 'qtyprocessed' ? 'qtyProcessed' :
                          fieldName === 'naturalripe' ? 'naturalRipe' : 'bip';
        
        const newValue = parseFloat(el.textContent) || 0;
        if (newValue !== originalValues[originalKey]) {
            el.classList.add('text-warning', 'fw-bold');
        } else {
            el.classList.remove('text-warning', 'fw-bold');
        }
    });
}

function submitEditForm(event) {
    event.preventDefault();
    
    if (!confirm('Are you sure you want to update this report? This will be logged in the audit trail.')) {
        return;
    }
    
    const form = document.getElementById('smrEditForm');
    const submitBtn = document.getElementById('submitBtn');
    const formData = new FormData(form);
    const reportId = formData.get('report_id');
    
    // Disable button
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
    
    // Clear previous errors
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    
    fetch('/reports/smr/update/' + reportId, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message and redirect
            alert('Report updated successfully!');
            window.location.href = '/reports/smr/view/' + reportId;
        } else {
            // Show errors
            if (data.data && data.data.errors) {
                data.data.errors.forEach(error => {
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
                                const feedback = el.nextElementSibling;
                                if (feedback && feedback.classList.contains('invalid-feedback')) {
                                    feedback.textContent = error;
                                }
                            }
                        }
                    }
                });
            }
            
            alert(data.message || 'Error updating report');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating the report');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save"></i> Update Report';
    });
}

// Initialize comparison on page load
document.addEventListener('DOMContentLoaded', function() {
    calculateEditPreview();
});
</script>

<style>
.form-label.required:after {
    content: " *";
    color: red;
}

.new-qty {
    transition: all 0.3s ease;
}

#comparisonTable td {
    vertical-align: middle;
}
</style>

<?php
$content = ob_get_clean();
require_once 'views/layout/main.php';
?>