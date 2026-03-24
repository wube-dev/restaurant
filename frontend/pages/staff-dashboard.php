<?php
session_start();

// Check if user is staff or admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

$page_title = "Staff Dashboard";
include_once '../components/header.php';

require_once __DIR__ . '/../../backend/models/Order.php';
$orderModel = new Order();

// Get all active orders (Pending, Preparing, Ready)
$orders = $orderModel->getAllActive();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['new_status'];
    
    $result = $orderModel->updateStatus($order_id, $new_status);
    
    if ($result['success']) {
        echo '<script>alert("Order status updated successfully!"); window.location.href="staff-dashboard.php";</script>';
    } else {
        echo '<script>alert("Failed to update status: ' . $result['message'] . '");</script>';
    }
}
?>

<style>
.staff-container {
    padding: 20px 0;
}

.stats-cards {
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
}

.stat-card h3 {
    font-size: 2rem;
    font-weight: 700;
    color: #f39c12;
    margin-bottom: 5px;
}

.stat-card p {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
}

.order-table {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    overflow: hidden;
}

.table {
    color: white;
    margin-bottom: 0;
}

.table thead th {
    background: rgba(243, 156, 18, 0.2);
    border-bottom: 2px solid #f39c12;
    color: #f39c12;
    font-weight: 600;
    padding: 15px;
}

.table tbody td {
    padding: 15px;
    vertical-align: middle;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.table tbody tr:hover {
    background: rgba(243, 156, 18, 0.1);
}

.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.status-pending {
    background: #f39c12;
    color: #000;
}

.status-preparing {
    background: #3498db;
    color: white;
}

.status-ready {
    background: #27ae60;
    color: white;
}

.status-delivered {
    background: #7f8c8d;
    color: white;
}

.btn-update {
    background: linear-gradient(135deg, #f39c12, #e67e22);
    border: none;
    border-radius: 25px;
    padding: 5px 15px;
    font-size: 0.8rem;
    transition: all 0.3s;
}

.btn-update:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
}

.order-items-list {
    font-size: 0.85rem;
}

.order-items-list span {
    display: inline-block;
    background: rgba(255,255,255,0.1);
    padding: 2px 8px;
    border-radius: 15px;
    margin: 2px;
}

@media (max-width: 768px) {
    .table {
        font-size: 0.8rem;
    }
    
    .table thead th,
    .table tbody td {
        padding: 10px;
    }
    
    .btn-update {
        padding: 3px 10px;
        font-size: 0.7rem;
    }
}
</style>

<div class="staff-container">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-5">Staff Dashboard</h1>
            <p class="lead">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
            <hr class="bg-warning">
        </div>
    </div>
    
    <!-- Statistics -->
    <?php
    $pending = 0;
    $preparing = 0;
    $ready = 0;
    
    foreach ($orders as $order) {
        switch($order['status']) {
            case 'Pending': $pending++; break;
            case 'Preparing': $preparing++; break;
            case 'Ready': $ready++; break;
        }
    }
    ?>
    
    <div class="stats-cards">
        <div class="stat-card">
            <h3><?php echo $pending; ?></h3>
            <p>Pending Orders</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $preparing; ?></h3>
            <p>In Preparation</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $ready; ?></h3>
            <p>Ready for Delivery</p>
        </div>
    </div>
    
    <!-- Orders Table -->
    <div class="order-table">
        <div class="p-3 bg-dark border-bottom">
            <h5 class="mb-0"><i class="fas fa-clipboard-list"></i> Active Orders</h5>
        </div>
        
        <?php if (empty($orders)): ?>
            <div class="text-center p-5">
                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                <h4>No Active Orders</h4>
                <p class="text-muted">All orders have been processed. Great job!</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>
                                    <strong>#<?php echo $order['id']; ?></strong>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($order['customer_name']); ?><br>
                                    <small class="text-muted"><?php echo $order['phone']; ?></small>
                                </td>
                                <td class="order-items-list">
                                    <?php foreach ($order['items'] as $item): ?>
                                        <span><?php echo htmlspecialchars($item['food_name']); ?> x<?php echo $item['quantity']; ?></span>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <strong>$<?php echo number_format($order['total'], 2); ?></strong>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                        <?php echo $order['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo date('H:i', strtotime($order['order_date'])); ?><br>
                                    <small><?php echo date('M d', strtotime($order['order_date'])); ?></small>
                                </td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <input type="hidden" name="new_status" value="<?php 
                                            if ($order['status'] == 'Pending') echo 'Preparing';
                                            elseif ($order['status'] == 'Preparing') echo 'Ready';
                                            elseif ($order['status'] == 'Ready') echo 'Delivered';
                                        ?>">
                                        <button type="submit" name="update_status" class="btn btn-update">
                                            <i class="fas fa-arrow-right"></i>
                                            <?php 
                                                if ($order['status'] == 'Pending') echo 'Start Preparing';
                                                elseif ($order['status'] == 'Preparing') echo 'Mark as Ready';
                                                elseif ($order['status'] == 'Ready') echo 'Mark as Delivered';
                                            ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include_once '../components/footer.php'; ?>