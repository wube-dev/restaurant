<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$page_title = "Manage Users";
include_once '../components/header.php';

require_once __DIR__ . '/../../backend/models/User.php';
$userModel = new User();

// Handle user actions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'delete') {
            $result = $userModel->delete($_POST['id']);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
        } elseif ($_POST['action'] === 'update_role') {
            $result = $userModel->updateRole($_POST['id'], $_POST['new_role']);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
        }
    }
}

// Get filter parameters
$roleFilter = $_GET['role'] ?? 'all';
$searchTerm = $_GET['search'] ?? '';

// Get all users
$allUsers = $userModel->getAllUsers();

// Apply filters
$filteredUsers = array_filter($allUsers, function($user) use ($roleFilter, $searchTerm) {
    // Role filter
    if ($roleFilter !== 'all' && $user['role'] !== $roleFilter) {
        return false;
    }
    
    // Search filter
    if ($searchTerm && stripos($user['name'], $searchTerm) === false && 
        stripos($user['email'], $searchTerm) === false) {
        return false;
    }
    
    return true;
});

// Statistics
$totalUsers = count($allUsers);
$totalCustomers = count(array_filter($allUsers, fn($u) => $u['role'] === 'customer'));
$totalStaff = count(array_filter($allUsers, fn($u) => $u['role'] === 'staff'));
$totalAdmins = count(array_filter($allUsers, fn($u) => $u['role'] === 'admin'));

$currentAdminId = $_SESSION['user_id'];

// Helper function
function truncateText($text, $length = 25) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}
?>

<style>
/* Users Management Styles */
.users-container {
    padding: 20px 0;
}

/* Stats Cards */
.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s;
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-5px);
    border-color: #ff6b35;
}

.stat-card i {
    font-size: 2rem;
    margin-bottom: 10px;
}

.stat-card.total i { color: #3498db; }
.stat-card.customers i { color: #2ecc71; }
.stat-card.staff i { color: #f39c12; }
.stat-card.admins i { color: #e74c3c; }

.stat-card h3 {
    font-size: 2rem;
    font-weight: 800;
    margin: 10px 0;
    color: white;
}

.stat-card p {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
    font-size: 0.9rem;
}

/* Filter Bar */
.filter-bar {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 15px 20px;
    margin-bottom: 25px;
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
}

.filter-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 8px 20px;
    border-radius: 25px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: rgba(255, 255, 255, 0.8);
    transition: all 0.3s;
    text-decoration: none;
    font-size: 0.9rem;
}

.filter-btn:hover, .filter-btn.active {
    background: #ff6b35;
    border-color: #ff6b35;
    color: white;
}

.search-box {
    display: flex;
    gap: 10px;
}

.search-box input {
    padding: 8px 15px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    color: white;
    width: 250px;
}

.search-box input:focus {
    outline: none;
    border-color: #ff6b35;
}

.search-box button {
    padding: 8px 20px;
    background: #ff6b35;
    border: none;
    border-radius: 25px;
    color: white;
    cursor: pointer;
}

/* Users Table */
.users-table-container {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 20px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.users-table {
    width: 100%;
    color: white;
    border-collapse: collapse;
}

.users-table th {
    background: rgba(255, 107, 53, 0.15);
    padding: 15px;
    text-align: left;
    font-weight: 600;
    color: #ff6b35;
    border-bottom: 2px solid rgba(255, 107, 53, 0.3);
}

.users-table td {
    padding: 15px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    vertical-align: middle;
}

.users-table tr:hover {
    background: rgba(255, 107, 53, 0.05);
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1rem;
}

.role-badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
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

.role-customer {
    background: linear-gradient(135deg, #2ecc71, #27ae60);
    color: white;
}

.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn-action {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.7rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-promote {
    background: rgba(46, 204, 113, 0.2);
    color: #2ecc71;
    border: 1px solid rgba(46, 204, 113, 0.3);
}

.btn-promote:hover {
    background: #2ecc71;
    color: white;
}

.btn-demote {
    background: rgba(241, 196, 15, 0.2);
    color: #f1c40f;
    border: 1px solid rgba(241, 196, 15, 0.3);
}

.btn-demote:hover {
    background: #f1c40f;
    color: #000;
}

.btn-delete {
    background: rgba(231, 76, 60, 0.2);
    color: #e74c3c;
    border: 1px solid rgba(231, 76, 60, 0.3);
}

.btn-delete:hover {
    background: #e74c3c;
    color: white;
}

.btn-protected {
    background: rgba(149, 165, 166, 0.2);
    color: #95a5a6;
    border: 1px solid rgba(149, 165, 166, 0.3);
    cursor: not-allowed;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 4rem;
    color: rgba(255, 255, 255, 0.3);
    margin-bottom: 20px;
}

/* Responsive */
@media (max-width: 768px) {
    .stats-row {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .users-table {
        font-size: 0.8rem;
    }
    
    .users-table th, 
    .users-table td {
        padding: 10px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-action {
        width: 100%;
        text-align: center;
    }
    
    .filter-bar {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-box {
        width: 100%;
    }
    
    .search-box input {
        flex: 1;
    }
}
</style>

<div class="users-container">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="display-6 fw-bold">User Management</h1>
            <p class="text-white-50">View and manage all users of the system</p>
        </div>
        <div>
            <a href="admin-dashboard.php" class="btn btn-outline-custom">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
    
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
            <i class="fas fa-<?php echo $messageType == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Statistics Cards -->
    <div class="stats-row">
        <div class="stat-card total" onclick="filterByRole('all')">
            <i class="fas fa-users"></i>
            <h3><?php echo $totalUsers; ?></h3>
            <p>Total Users</p>
        </div>
        <div class="stat-card customers" onclick="filterByRole('customer')">
            <i class="fas fa-user"></i>
            <h3><?php echo $totalCustomers; ?></h3>
            <p>Customers</p>
        </div>
        <div class="stat-card staff" onclick="filterByRole('staff')">
            <i class="fas fa-user-tie"></i>
            <h3><?php echo $totalStaff; ?></h3>
            <p>Staff Members</p>
        </div>
        <div class="stat-card admins" onclick="filterByRole('admin')">
            <i class="fas fa-crown"></i>
            <h3><?php echo $totalAdmins; ?></h3>
            <p>Administrators</p>
        </div>
    </div>
    
    <!-- Filter Bar -->
    <div class="filter-bar">
        <div class="filter-buttons">
            <a href="?role=all&search=<?php echo urlencode($searchTerm); ?>" class="filter-btn <?php echo $roleFilter == 'all' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> All Users
            </a>
            <a href="?role=customer&search=<?php echo urlencode($searchTerm); ?>" class="filter-btn <?php echo $roleFilter == 'customer' ? 'active' : ''; ?>">
                <i class="fas fa-user"></i> Customers
            </a>
            <a href="?role=staff&search=<?php echo urlencode($searchTerm); ?>" class="filter-btn <?php echo $roleFilter == 'staff' ? 'active' : ''; ?>">
                <i class="fas fa-user-tie"></i> Staff
            </a>
            <a href="?role=admin&search=<?php echo urlencode($searchTerm); ?>" class="filter-btn <?php echo $roleFilter == 'admin' ? 'active' : ''; ?>">
                <i class="fas fa-crown"></i> Admins
            </a>
        </div>
        
        <form method="GET" class="search-box">
            <input type="hidden" name="role" value="<?php echo $roleFilter; ?>">
            <input type="text" name="search" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($searchTerm); ?>">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
            <?php if ($searchTerm): ?>
                <a href="?role=<?php echo $roleFilter; ?>" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>
    
    <!-- Users Table -->
    <div class="users-table-container">
        <table class="users-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </thead>
                <tbody>
                    <?php if (empty($filteredUsers)): ?>
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="fas fa-user-slash"></i>
                                <p>No users found</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($filteredUsers as $user): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="user-avatar" style="background: <?php 
                                            echo $user['role'] == 'admin' ? '#e74c3c' : ($user['role'] == 'staff' ? '#3498db' : '#2ecc71'); 
                                        ?>;">
                                            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                                            <?php if ($user['id'] == $currentAdminId): ?>
                                                <span class="badge bg-warning text-dark ms-2">You</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo $user['phone'] ? htmlspecialchars($user['phone']) : '—'; ?></td>
                                <td>
                                    <span class="role-badge role-<?php echo $user['role']; ?>">
                                        <i class="fas fa-<?php echo $user['role'] == 'admin' ? 'crown' : ($user['role'] == 'staff' ? 'user-tie' : 'user'); ?>"></i>
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td class="action-buttons">
                                    <?php if ($user['id'] != $currentAdminId): ?>
                                        <?php if ($user['role'] == 'staff'): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="update_role">
                                                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                                <input type="hidden" name="new_role" value="admin">
                                                <button type="submit" class="btn-action btn-promote" onclick="return confirm('Promote <?php echo addslashes($user['name']); ?> to Admin?')">
                                                    <i class="fas fa-arrow-up"></i> Promote
                                                </button>
                                            </form>
                                        <?php elseif ($user['role'] == 'admin'): ?>
                                            <?php if ($totalAdmins > 1): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="update_role">
                                                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                                    <input type="hidden" name="new_role" value="staff">
                                                    <button type="submit" class="btn-action btn-demote" onclick="return confirm('Demote <?php echo addslashes($user['name']); ?> to Staff?')">
                                                        <i class="fas fa-arrow-down"></i> Demote
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <?php if ($user['role'] != 'admin' || $totalAdmins > 1): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" class="btn-action btn-delete" onclick="return confirm('Delete <?php echo addslashes($user['name']); ?>?\n\nThis action cannot be undone.')">
                                                    <i class="fas fa-trash-alt"></i> Delete
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <button class="btn-action btn-protected" disabled>
                                            <i class="fas fa-shield-alt"></i> Current Account
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Export Options -->
        <div class="mt-4 text-end">
            <button class="btn btn-outline-custom" onclick="exportToCSV()">
                <i class="fas fa-download"></i> Export to CSV
            </button>
        </div>
    </div>

<script>
function filterByRole(role) {
    const currentSearch = '<?php echo addslashes($searchTerm); ?>';
    window.location.href = `?role=${role}&search=${currentSearch}`;
}

function exportToCSV() {
    let csv = "Name,Email,Phone,Role,Joined Date\n";
    <?php foreach ($filteredUsers as $user): ?>
        csv += `"<?php echo addslashes($user['name']); ?>","<?php echo $user['email']; ?>","<?php echo $user['phone'] ?? ''; ?>","<?php echo $user['role']; ?>","<?php echo $user['created_at']; ?>"\n`;
    <?php endforeach; ?>
    
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'users_export.csv';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}
</script>

<?php include_once '../components/footer.php'; ?>