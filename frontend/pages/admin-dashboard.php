<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$page_title = "Admin Dashboard";
include_once '../components/header.php';

// Include models
require_once __DIR__ . '/../../backend/models/Order.php';
require_once __DIR__ . '/../../backend/models/User.php';
require_once __DIR__ . '/../../backend/models/Food.php';

// Create objects
$orderModel = new Order();
$userModel = new User();
$foodModel = new Food();

// Get statistics
$stats = $orderModel->getStats();
$totalUsers = count($userModel->getAllUsers());
$totalFood = $foodModel->countAll();
$orderCounts = $orderModel->countByStatus();

// Get recent orders
$activeOrders = $orderModel->getAllActive();
$recentOrders = array_slice($activeOrders, 0, 5);
?>

<style>
/* Admin Panel Layout */
.admin-container {
    display: flex;
    min-height: calc(100vh - 76px);
    gap: 20px;
}

/* Sidebar Styles */
.admin-sidebar {
    width: 280px;
    background: rgba(15, 15, 17, 0.6);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 20px 0;
    border: 1px solid rgba(255, 255, 255, 0.1);
    position: sticky;
    top: 90px;
    height: fit-content;
}

.sidebar-header {
    padding: 0 20px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    margin-bottom: 20px;
}

.sidebar-header h4 {
    color: #ff6b35;
    margin-bottom: 5px;
}

.sidebar-header p {
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.85rem;
    margin: 0;
}

.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-menu li {
    margin-bottom: 5px;
}

.sidebar-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all 0.3s;
    border-left: 3px solid transparent;
}

.sidebar-menu a i {
    width: 24px;
    font-size: 1.1rem;
}

.sidebar-menu a:hover {
    background: rgba(255, 107, 53, 0.1);
    color: #ff6b35;
    border-left-color: #ff6b35;
}

.sidebar-menu .active a {
    background: rgba(255, 107, 53, 0.15);
    color: #ff6b35;
    border-left-color: #ff6b35;
}

/* Main Content Area */
.admin-content {
    flex: 1;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 20px;
    padding: 20px;
}

/* Stat Cards */
.stat-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    border-color: #ff6b35;
}

.stat-card i {
    font-size: 2rem;
    color: #ff6b35;
    margin-bottom: 10px;
}

.stat-card h2 {
    font-size: 2rem;
    font-weight: 800;
    margin: 10px 0;
    color: white;
}

.stat-card p {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
}

/* Table Styles */
.table {
    color: white;
    margin-bottom: 0;
}

.table thead th {
    background: rgba(255, 107, 53, 0.2);
    border-bottom: 2px solid #ff6b35;
    color: #ff6b35;
    padding: 12px;
}

.table tbody td {
    padding: 12px;
    vertical-align: middle;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.table tbody tr:hover {
    background: rgba(255, 107, 53, 0.05);
}

.badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
}

/* Responsive */
@media (max-width: 768px) {
    .admin-container {
        flex-direction: column;
    }
    
    .admin-sidebar {
        width: 100%;
        position: static;
    }
    
    .sidebar-menu {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        padding: 0 15px;
    }
    
    .sidebar-menu li {
        flex: 1;
        min-width: 120px;
    }
    
    .sidebar-menu a {
        justify-content: center;
        border-left: none;
        border-bottom: 2px solid transparent;
    }
    
    .sidebar-menu a:hover,
    .sidebar-menu .active a {
        border-left-color: transparent;
        border-bottom-color: #ff6b35;
    }
}
</style>

<div class="admin-container">
    <!-- Sidebar Navigation -->
    <div class="admin-sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-crown"></i> Admin Panel</h4>
            <p><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
        </div>
        
        <ul class="sidebar-menu">
            <li class="active">
                <a href="admin-dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="admin-food.php">
                    <i class="fas fa-utensils"></i>
                    <span>Manage Food</span>
                </a>
            </li>
            <li>
                <a href="admin-staff.php">
                    <i class="fas fa-users"></i>
                    <span>Manage Staff</span>
                </a>
            </li>
            <li>
                <a href="admin-orders.php">
                    <i class="fas fa-clipboard-list"></i>
                    <span>View Orders</span>
                </a>
            </li>
            <li>
    <a href="admin-users.php">
        <i class="fas fa-users"></i>
        <span>All Users</span>
    </a>
</li>
            <li>
                <a href="admin-reports.php">
                    <i class="fas fa-chart-line"></i>
                    <span>Monthly Reports</span>
                </a>
            </li>
            <li>
                <a href="admin-archive.php">
                    <i class="fas fa-archive"></i>
                    <span>Order Archive</span>
                </a>
            </li>
            <li>
                <a href="/restaurant/backend/logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="admin-content">
        <h1 class="mb-4">Dashboard</h1>
        <p class="lead mb-4">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <i class="fas fa-shopping-cart"></i>
                    <h2><?php echo $stats['total_orders']; ?></h2>
                    <p>Total Orders</p>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <i class="fas fa-clock"></i>
                    <h2><?php echo $orderCounts['Pending']; ?></h2>
                    <p>Pending Orders</p>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h2><?php echo $totalUsers; ?></h2>
                    <p>Total Users</p>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <i class="fas fa-utensils"></i>
                    <h2><?php echo $totalFood; ?></h2>
                    <p>Menu Items</p>
                </div>
            </div>
        </div>
        
        <!-- Revenue Cards -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="stat-card">
                    <i class="fas fa-dollar-sign"></i>
                    <h2>$<?php echo number_format($stats['today_revenue'], 2); ?></h2>
                    <p>Today's Revenue</p>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <h2>$<?php echo number_format($stats['month_revenue'], 2); ?></h2>
                    <p>This Month's Revenue</p>
                </div>
            </div>
        </div>
        
        <!-- Recent Orders -->
        <div class="card bg-transparent border-0">
            <div class="card-header bg-dark border-0 rounded-3 mb-3">
                <h5 class="mb-0"><i class="fas fa-history"></i> Recent Orders</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            32
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentOrders)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No orders found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td><strong>#<?php echo $order['id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                        <td>
                                            <?php 
                                            $itemNames = [];
                                            foreach ($order['items'] as $item) {
                                                $itemNames[] = $item['food_name'] . ' x' . $item['quantity'];
                                            }
                                            echo implode(', ', array_slice($itemNames, 0, 2));
                                            if (count($itemNames) > 2) echo '...';
                                            ?>
                                        </td>
                                        <td>$<?php echo number_format($order['total'], 2); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $order['status'] == 'Pending' ? 'warning' : 
                                                    ($order['status'] == 'Preparing' ? 'info' : 
                                                    ($order['status'] == 'Ready' ? 'success' : 'secondary')); 
                                            ?>">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, H:i', strtotime($order['order_date'])); ?></td>
                                        <td>
                                            <a href="admin-order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card bg-transparent border-0">
                    <div class="card-header bg-dark border-0 rounded-3 mb-3">
                        <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="admin-food.php" class="btn btn-primary-custom">
                                <i class="fas fa-plus"></i> Add New Food
                            </a>
                            <a href="admin-orders.php" class="btn btn-outline-custom">
                                <i class="fas fa-clipboard-list"></i> View All Orders
                            </a>
                            <a href="admin-staff.php" class="btn btn-outline-custom">
                                <i class="fas fa-user-plus"></i> Add Staff
                            </a>
                            <a href="admin-reports.php" class="btn btn-outline-custom">
                                <i class="fas fa-chart-line"></i> Generate Report
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.btn-primary-custom {
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border: none;
    border-radius: 50px;
    padding: 10px 25px;
    font-weight: 600;
    transition: all 0.3s;
    color: white;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4);
    color: white;
}

.btn-outline-custom {
    border: 2px solid #ff6b35;
    background: transparent;
    color: #ff6b35;
    border-radius: 50px;
    padding: 8px 20px;
    transition: all 0.3s;
}

.btn-outline-custom:hover {
    background: #ff6b35;
    color: white;
    transform: translateY(-2px);
}

.card {
    background: rgba(255, 255, 255, 0.03) !important;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.card-header {
    background: rgba(255, 107, 53, 0.1) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}
</style>

<?php include_once '../components/footer.php'; ?>