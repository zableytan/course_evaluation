<?php
$pageTitle = 'Audit Logs';
$currentPage = 'admin';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Audit Logs</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Audit Logs</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-2">
                <label class="form-label">Date From</label>
                <input type="date" class="form-control" name="date_from" 
                       value="<?php echo htmlspecialchars($_GET['date_from'] ?? date('Y-m-01')); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date To</label>
                <input type="date" class="form-control" name="date_to" 
                       value="<?php echo htmlspecialchars($_GET['date_to'] ?? date('Y-m-t')); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Action</label>
                <select class="form-select" name="action">
                    <option value="">All</option>
                    <option value="CREATE">CREATE</option>
                    <option value="UPDATE">UPDATE</option>
                    <option value="DELETE">DELETE</option>
                    <option value="VIEW">VIEW</option>
                    <option value="LOGIN">LOGIN</option>
                    <option value="LOGOUT">LOGOUT</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Table</label>
                <select class="form-select" name="table">
                    <option value="">All</option>
                    <option value="smr_reports">SMR</option>
                    <option value="ipr_reports">IPR</option>
                    <option value="dpsi_reports">DPSI</option>
                    <option value="dpr_reports">DPR</option>
                    <option value="dprr_reports">DPRR</option>
                    <option value="msr_reports">MSR</option>
                    <option value="mib_reports">MIB</option>
                    <option value="sdm_reports">SDM</option>
                    <option value="users">Users</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block w-100">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Logs Table -->
<div class="card">
    <div class="card-header"><i class="fas fa-history"></i> Activity Log</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>Date/Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Table</th>
                        <th>Record ID</th>
                        <th>IP Address</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No audit logs found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td>
                                    <small><?php echo date('M d, Y H:i:s', strtotime($log['created_at'])); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($log['username'] ?? 'System'); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $log['action'] == 'CREATE' ? 'success' : 
                                            ($log['action'] == 'UPDATE' ? 'warning' : 
                                            ($log['action'] == 'DELETE' ? 'danger' : 'secondary')); 
                                    ?>">
                                        <?php echo $log['action']; ?>
                                    </span>
                                </td>
                                <td><small><?php echo htmlspecialchars($log['table_name']); ?></small></td>
                                <td><?php echo $log['record_id']; ?></td>
                                <td><small><?php echo htmlspecialchars($log['ip_address']); ?></small></td>
                                <td>
                                    <?php if ($log['new_values']): ?>
                                        <button class="btn btn-sm btn-outline-info" 
                                                onclick="showDetails('<?php echo htmlspecialchars($log['new_values']); ?>')">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    <?php endif; ?>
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
function showDetails(jsonData) {
    const data = JSON.parse(jsonData);
    let message = '';
    for (const [key, value] of Object.entries(data)) {
        message += key + ': ' + value + '\n';
    }
    alert(message);
}
</script>