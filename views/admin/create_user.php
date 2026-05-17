<?php
$pageTitle = 'Create User';
$currentPage = 'admin';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Create New User</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/admin/users">Users</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>
    <a href="/admin/users" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-user-plus"></i> User Details</div>
            <div class="card-body">
                <form id="createUserForm" onsubmit="submitForm(event)">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Username</label>
                            <input type="text" class="form-control" name="username" required 
                                   minlength="3" maxlength="50">
                            <small class="text-muted">Minimum 3 characters</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Password</label>
                            <input type="password" class="form-control" name="password" required 
                                   minlength="8" id="password">
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Confirm Password</label>
                            <input type="password" class="form-control" name="confirm_password" required 
                                   minlength="8" id="confirmPassword">
                            <div class="invalid-feedback" id="passwordMatchError"></div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Role</label>
                            <select class="form-select" name="role_id" required>
                                <option value="">Select Role</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?php echo $role['role_id']; ?>">
                                        <?php echo htmlspecialchars($role['role_name']); ?> 
                                        (Level <?php echo $role['permission_level']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create User
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-shield-alt"></i> Role Guide</div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr><th>Role</th><th>Level</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($roles as $role): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($role['role_name']); ?></td>
                                <td><?php echo $role['permission_level']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <small class="text-muted">Higher level = more permissions</small>
            </div>
        </div>
    </div>
</div>

<script>
function submitForm(event) {
    event.preventDefault();
    
    // Check passwords match
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirmPassword').value;
    
    if (password !== confirm) {
        document.getElementById('passwordMatchError').textContent = 'Passwords do not match';
        document.getElementById('confirmPassword').classList.add('is-invalid');
        return;
    }
    
    const form = document.getElementById('createUserForm');
    const formData = new FormData(form);
    
    fetch('/admin/users/store', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert('User created successfully!');
            window.location.href = '/admin/users';
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        alert('An error occurred');
        console.error(error);
    });
}

// Clear password match error on input
document.getElementById('confirmPassword').addEventListener('input', function() {
    this.classList.remove('is-invalid');
});
</script>