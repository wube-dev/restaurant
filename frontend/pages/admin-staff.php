<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$page_title = "Manage Staff";
include_once '../components/header.php';

require_once __DIR__ . '/../../backend/models/User.php';
$userModel = new User();

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            // Check if email exists
            $existingUser = $userModel->findByEmail($_POST['email']);
            if ($existingUser) {
                $message = 'Email already exists!';
                $messageType = 'danger';
            } else {
                $result = $userModel->createStaff(
                    $_POST['name'],
                    $_POST['email'],
                    $_POST['phone'],
                    $_POST['password'],
                    $_POST['role'] ?? 'staff'
                );
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'danger';
            }
        } elseif ($_POST['action'] === 'update_role') {
            // Update user role (promote/demote)
            $result = $userModel->updateRole($_POST['id'], $_POST['new_role']);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
        } elseif ($_POST['action'] === 'delete') {
            $result = $userModel->delete($_POST['id']);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
        }
    }
}

// Get all staff members (including admins)
$staffMembers = $userModel->getAllStaff();
$currentAdminId = $_SESSION['user_id'];

// Helper function to truncate name
function truncateName($name, $length = 18) {
    if (strlen($name) > $length) {
        return substr($name, 0, $length) . '...';
    }
    return $name;
}
?>

<style>
/* Staff Management Styles */
.staff-container {
    padding: 20px 0;
}

/* Header Stats */
.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-box {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s;
}

.stat-box:hover {
    transform: translateY(-5px);
    border-color: #ff6b35;
}

.stat-box i {
    font-size: 2rem;
    color: #ff6b35;
    margin-bottom: 10px;
}

.stat-box h3 {
    font-size: 2rem;
    font-weight: 800;
    margin: 10px 0;
    color: white;
}

.stat-box p {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
    font-size: 0.9rem;
}

/* Staff Grid */
.staff-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.staff-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s;
    position: relative;
}

.staff-card:hover {
    transform: translateY(-5px);
    border-color: #ff6b35;
    box-shadow: 0 10px 30px rgba(255, 107, 53, 0.2);
}

.staff-card-header {
    background: linear-gradient(135deg, rgba(255, 107, 53, 0.2), rgba(255, 59, 47, 0.1));
    padding: 20px;
    text-align: center;
    position: relative;
}

.staff-avatar {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.3);
    position: relative;
}

.staff-avatar i {
    font-size: 40px;
    color: white;
}

.role-badge {
    position: absolute;
    bottom: -5px;
    right: -5px;
    background: #1a1a1f;
    border-radius: 50%;
    padding: 5px;
    font-size: 12px;
}

.staff-card-header h4 {
    font-size: 1.2rem;
    margin: 0;
    color: white;
}

.staff-role-tag {
    display: inline-block;
    padding: 5px 15px;
    border-radius: 25px;
    font-size: 0.75rem;
    margin-top: 10px;
    font-weight: 600;
}

.role-admin {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
}

.role-staff {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
}

.staff-card-body {
    padding: 20px;
}

.staff-info {
    margin-bottom: 15px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.info-item i {
    width: 24px;
    color: #ff6b35;
    font-size: 0.9rem;
}

.info-item span {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.85rem;
    word-break: break-word;
}

.info-item strong {
    color: white;
    font-weight: 500;
}

.staff-card-footer {
    padding: 15px 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    flex-wrap: wrap;
}

.btn-action {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.btn-promote {
    background: rgba(46, 204, 113, 0.2);
    color: #2ecc71;
    border: 1px solid rgba(46, 204, 113, 0.3);
}

.btn-promote:hover {
    background: #2ecc71;
    color: white;
    transform: translateY(-2px);
}

.btn-demote {
    background: rgba(241, 196, 15, 0.2);
    color: #f1c40f;
    border: 1px solid rgba(241, 196, 15, 0.3);
}

.btn-demote:hover {
    background: #f1c40f;
    color: #000;
    transform: translateY(-2px);
}

.btn-delete {
    background: rgba(231, 76, 60, 0.2);
    color: #e74c3c;
    border: 1px solid rgba(231, 76, 60, 0.3);
}

.btn-delete:hover {
    background: #e74c3c;
    color: white;
    transform: translateY(-2px);
}

.btn-protected {
    background: rgba(149, 165, 166, 0.2);
    color: #95a5a6;
    border: 1px solid rgba(149, 165, 166, 0.3);
    cursor: not-allowed;
}

/* Modal Styles */
.modal-content {
    background: #1a1a1f;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
}

.modal-header {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    background: rgba(255, 107, 53, 0.1);
}

.modal-header h5 {
    color: #ff6b35;
}

.modal-footer {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.form-control, .form-select {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: white;
    border-radius: 12px;
    padding: 12px 15px;
}

.form-control:focus, .form-select:focus {
    background: rgba(255, 255, 255, 0.1);
    border-color: #ff6b35;
    box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.25);
    color: white;
}

.form-label {
    color: rgba(255, 255, 255, 0.9);
    font-weight: 500;
    margin-bottom: 8px;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 20px;
}

.empty-state i {
    font-size: 4rem;
    color: rgba(255, 107, 53, 0.5);
    margin-bottom: 20px;
}

/* Responsive */
@media (max-width: 768px) {
    .stats-row {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    
    .staff-grid {
        grid-template-columns: 1fr;
    }
    
    .stat-box h3 {
        font-size: 1.5rem;
    }
    
    .staff-card-footer {
        flex-direction: column;
    }
    
    .btn-action {
        width: 100%;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .stats-row {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="staff-container">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="display-6 fw-bold">Staff Management</h1>
            <p class="text-white-50">Manage staff accounts, roles, and permissions</p>
        </div>
        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addStaffModal">
            <i class="fas fa-user-plus"></i> Add New Staff
        </button>
    </div>
    
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
            <i class="fas fa-<?php echo $messageType == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Statistics -->
    <div class="stats-row">
        <div class="stat-box">
            <i class="fas fa-users"></i>
            <h3><?php echo count($staffMembers); ?></h3>
            <p>Total Staff</p>
        </div>
        <div class="stat-box">
            <i class="fas fa-crown"></i>
            <h3><?php 
                $adminCount = 0;
                foreach ($staffMembers as $staff) {
                    if ($staff['role'] == 'admin') $adminCount++;
                }
                echo $adminCount;
            ?></h3>
            <p>Administrators</p>
        </div>
        <div class="stat-box">
            <i class="fas fa-user-tie"></i>
            <h3><?php 
                $staffCount = 0;
                foreach ($staffMembers as $staff) {
                    if ($staff['role'] == 'staff') $staffCount++;
                }
                echo $staffCount;
            ?></h3>
            <p>Staff Members</p>
        </div>
        <div class="stat-box">
            <i class="fas fa-calendar-alt"></i>
            <h3><?php echo date('M Y'); ?></h3>
            <p>Current Month</p>
        </div>
    </div>
    
    <!-- Staff Grid -->
    <?php if (empty($staffMembers)): ?>
        <div class="empty-state">
            <i class="fas fa-users-slash"></i>
            <h4>No Staff Members</h4>
            <p>Click the "Add New Staff" button to create staff accounts</p>
            <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                <i class="fas fa-user-plus"></i> Add Your First Staff
            </button>
        </div>
    <?php else: ?>
        <div class="staff-grid">
            <?php foreach ($staffMembers as $staff): ?>
                <div class="staff-card">
                    <div class="staff-card-header">
                        <div class="staff-avatar">
                            <i class="fas fa-user-<?php echo $staff['role'] == 'admin' ? 'crown' : 'tie'; ?>"></i>
                            <?php if ($staff['id'] == $currentAdminId): ?>
                                <div class="role-badge" title="Current User">
                                    <i class="fas fa-star" style="color: #ff6b35;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h4 title="<?php echo htmlspecialchars($staff['name']); ?>">
                            <?php echo truncateName(htmlspecialchars($staff['name']), 20); ?>
                            <?php if ($staff['id'] == $currentAdminId): ?>
                                <small style="font-size: 0.7rem; color: #ff6b35;">(You)</small>
                            <?php endif; ?>
                        </h4>
                        <span class="staff-role-tag role-<?php echo $staff['role']; ?>">
                            <i class="fas fa-<?php echo $staff['role'] == 'admin' ? 'crown' : 'user-check'; ?>"></i>
                            <?php echo ucfirst($staff['role']); ?>
                        </span>
                    </div>
                    
                    <div class="staff-card-body">
                        <div class="staff-info">
                            <div class="info-item">
                                <i class="fas fa-envelope"></i>
                                <span title="<?php echo htmlspecialchars($staff['email']); ?>">
                                    <strong>Email:</strong> <?php echo truncateName(htmlspecialchars($staff['email']), 28); ?>
                                </span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-phone"></i>
                                <span><strong>Phone:</strong> <?php echo $staff['phone'] ? htmlspecialchars($staff['phone']) : 'Not provided'; ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-calendar-check"></i>
                                <span><strong>Joined:</strong> <?php echo date('M d, Y', strtotime($staff['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="staff-card-footer">
                        <?php if ($staff['id'] == $currentAdminId): ?>
                            <button class="btn-action btn-protected" disabled>
                                <i class="fas fa-shield-alt"></i> Current Account
                            </button>
                        <?php else: ?>
                            <?php if ($staff['role'] == 'staff'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="update_role">
                                    <input type="hidden" name="id" value="<?php echo $staff['id']; ?>">
                                    <input type="hidden" name="new_role" value="admin">
                                    <button type="submit" class="btn-action btn-promote" onclick="return confirm('Promote <?php echo addslashes($staff['name']); ?> to Admin?\n\nThey will have full access to all admin features.')">
                                        <i class="fas fa-arrow-up"></i> Promote to Admin
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="update_role">
                                    <input type="hidden" name="id" value="<?php echo $staff['id']; ?>">
                                    <input type="hidden" name="new_role" value="staff">
                                    <button type="submit" class="btn-action btn-demote" onclick="return confirm('Demote <?php echo addslashes($staff['name']); ?> to Staff?\n\nThey will lose admin privileges.')">
                                        <i class="fas fa-arrow-down"></i> Demote to Staff
                                    </button>
                                </form>
                            <?php endif; ?>
                            
                            <button class="btn-action btn-delete" onclick="deleteStaff(<?php echo $staff['id']; ?>, '<?php echo addslashes($staff['name']); ?>')">
                                <i class="fas fa-trash-alt"></i> Remove
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="addStaffForm">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus text-warning"></i> Add New Staff Member
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" class="form-control" name="name" required placeholder="Enter full name">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email Address *</label>
                        <input type="email" class="form-control" name="email" required placeholder="staff@restaurant.com">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone" placeholder="+1 234 567 890">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Role *</label>
                        <select class="form-select" name="role" required>
                            <option value="staff">Staff Member</option>
                            <option value="admin">Administrator</option>
                        </select>
                        <small class="text-muted">Admins have full access to all system features</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password *</label>
                        <input type="password" class="form-control" name="password" required placeholder="Minimum 6 characters">
                        <small class="text-muted">Password will be hashed for security</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Add Staff Member</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function deleteStaff(id, name) {
    if (confirm(`⚠️ WARNING: Are you sure you want to remove "${name}" from the system?\n\nThis action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

// Form validation
document.getElementById('addStaffForm')?.addEventListener('submit', function(e) {
    const password = this.querySelector('input[name="password"]').value;
    if (password.length < 6) {
        e.preventDefault();
        alert('Password must be at least 6 characters long');
        return false;
    }
});
</script>

<?php include_once '../components/footer.php'; ?>