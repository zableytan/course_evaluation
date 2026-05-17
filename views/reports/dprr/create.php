<?php
$pageTitle = 'Create DPRR Report';
$currentPage = 'dprr';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Create Piece Rate Report</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/reports/dprr">DPRR Reports</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>
    <a href="/reports/dprr" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-money-bill-wave"></i> Piece Rate Details
            </div>
            <div class="card-body">
                <form id="dprrForm" onsubmit="submitForm(event)">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Production Date</label>
                            <input type="date" class="form-control" name="production_date" required 
                                   max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Worker Name</label>
                            <input type="text" class="form-control" name="worker_name" required 
                                   placeholder="Enter worker name">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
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
                        <div class="col-md-3">
                            <label class="form-label required">Cases</label>
                            <input type="number" class="form-control" name="cases" step="0.01" min="0" 
                                   value="0.00" required onchange="calculateTotal()">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label required">Case Price (₱)</label>
                            <input type="number" class="form-control" name="case_price" step="0.01" min="0" 
                                   value="0.00" required onchange="calculateTotal()">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Scess Packing (₱)</label>
                            <input type="number" class="form-control" name="scess_packing" step="0.01" min="0" 
                                   value="0.00" onchange="calculateTotal()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">QA Rejection (₱)</label>
                            <input type="number" class="form-control" name="qa_rejection" step="0.01" min="0" 
                                   value="0.00" onchange="calculateTotal()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Old Packs (₱)</label>
                            <input type="number" class="form-control" name="old_packs" step="0.01" min="0" 
                                   value="0.00" onchange="calculateTotal()">
                        </div>
                    </div>
                    
                    <!-- Total Preview -->
                    <div class="alert alert-success">
                        <strong>Total Compensation:</strong>
                        <span id="totalCompensation" class="h4 ms-2">₱0.00</span>
                        <br>
                        <small class="text-muted">Formula: (Cases × Case Price) + Scess Packing - QA Rejection + Old Packs</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea class="form-control" name="remarks" rows="2"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save DPRR Report
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function calculateTotal() {
    const cases = parseFloat(document.querySelector('[name="cases"]').value) || 0;
    const casePrice = parseFloat(document.querySelector('[name="case_price"]').value) || 0;
    const scess = parseFloat(document.querySelector('[name="scess_packing"]').value) || 0;
    const qa = parseFloat(document.querySelector('[name="qa_rejection"]').value) || 0;
    const old = parseFloat(document.querySelector('[name="old_packs"]').value) || 0;
    
    const total = (cases * casePrice) + scess - qa + old;
    document.getElementById('totalCompensation').textContent = '₱' + total.toFixed(2);
}

function submitForm(event) {
    event.preventDefault();
    const form = document.getElementById('dprrForm');
    const formData = new FormData(form);
    
    fetch('/reports/dprr/store', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/reports/dprr/view/' + data.data.report_id;
        } else {
            alert(data.message);
        }
    });
}
</script>