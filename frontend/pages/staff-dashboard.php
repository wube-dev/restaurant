<?php
// ============================================================
// STAFF DASHBOARD - MUST BE FIRST, NO OUTPUT BEFORE THIS
// ============================================================

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is staff or admin - REDIRECT BEFORE ANY OUTPUT
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

// Include database connection for queries
require_once __DIR__ . '/../../backend/config/database.php';
require_once __DIR__ .'/../../backend/models/Order.php';

$orderModel = new Order();

// Get all active orders (Pending, Preparing, Ready)
$orders = $orderModel->getAllActive();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['new_status'];
    
    $result = $orderModel->updateStatus($order_id, $new_status);
    
    // If order is delivered, update payment status to Paid
    if ($new_status == 'Delivered') {
        global $conn;
        $update_payment = "UPDATE orders SET payment_status = 'Paid' WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_payment);
        mysqli_stmt_bind_param($stmt, "i", $order_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    
    if ($result['success']) {
        header('Location: staff-dashboard.php');
        exit;
    }
}

// Calculate statistics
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

// Set page title before including header
$page_title = "Staff Dashboard";

// NOW include header - after all PHP logic is done
include_once '../components/header.php';
?>

<style>
.staff-container {
    padding: 20px 0;
}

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
}

.stat-card:hover {
    transform: translateY(-5px);
    border-color: #ff6b35;
}

.stat-card h3 {
    font-size: 2rem;
    font-weight: 800;
    color: #ff6b35;
    margin: 10px 0;
}

.stat-card p {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
}

.order-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    margin-bottom: 20px;
    overflow: hidden;
    transition: all 0.3s;
}

.order-card:hover {
    transform: translateX(5px);
    border-color: #ff6b35;
}

.order-header {
    background: rgba(255, 107, 53, 0.1);
    padding: 15px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.order-id {
    font-size: 1.1rem;
    font-weight: bold;
    color: #ff6b35;
}

.order-body {
    padding: 20px;
}

.order-items span {
    display: inline-block;
    background: rgba(255, 107, 53, 0.2);
    padding: 5px 12px;
    border-radius: 20px;
    margin: 3px;
    font-size: 0.85rem;
}

.status-badge {
    padding: 5px 15px;
    border-radius: 25px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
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
    background: #2ecc71;
    color: white;
}

.btn-update {
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border: none;
    border-radius: 25px;
    padding: 8px 20px;
    color: white;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-update:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4);
}

.empty-state {
    text-align: center;
    padding: 60px;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 20px;
}

@media (max-width: 768px) {
    .order-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .stats-row {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<div class="staff-container">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-5 fw-bold">Staff Dashboard</h1>
            <p class="lead">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
            <hr class="bg-warning">
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-row">
        <div class="stat-card">
            <i class="fas fa-clock fa-2x text-warning"></i>
            <h3><?php echo $pending; ?></h3>
            <p>Pending Orders</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-cooking fa-2x text-info"></i>
            <h3><?php echo $preparing; ?></h3>
            <p>In Preparation</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-check-circle fa-2x text-success"></i>
            <h3><?php echo $ready; ?></h3>
            <p>Ready for Delivery</p>
        </div>
    </div>
    
    <!-- Orders List -->
    <h3 class="mb-3"><i class="fas fa-clipboard-list"></i> Active Orders</h3>
    
    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
            <h4>No Active Orders</h4>
            <p>All orders have been processed. Great job!</p>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <span class="order-id">Order #<?php echo $order['id']; ?></span>
                        <span class="ms-3">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($order['customer_name']); ?>
                        </span>
                        <span class="ms-3">
                            <i class="fas fa-phone"></i> <?php echo $order['phone'] ?? 'No phone'; ?>
                        </span>
                    </div>
                    <div>
                        <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                            <i class="fas fa-<?php 
                                echo $order['status'] == 'Pending' ? 'clock' : 
                                    ($order['status'] == 'Preparing' ? 'cooking' : 'check-circle'); 
                            ?>"></i>
                            <?php echo $order['status']; ?>
                        </span>
                    </div>
                </div>
                
                <div class="order-body">
                    <div class="row">
                        <div class="col-md-8">
                            <strong>Items:</strong>
                            <div class="order-items mt-2">
                                <?php foreach ($order['items'] as $item): ?>
                                    <span><?php echo htmlspecialchars($item['food_name']); ?> x<?php echo $item['quantity']; ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-3">
                                <strong>Delivery Address:</strong>
                                <p class="text-muted mb-0"><?php echo htmlspecialchars($order['address']); ?></p>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="mb-3">
                                <strong>Total:</strong>
                                <span class="h4 text-warning">$<?php echo number_format($order['total'], 2); ?></span>
                            </div>
                            
                            <?php if ($order['status'] != 'Delivered'): ?>
                                <form method="POST">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <input type="hidden" name="new_status" value="<?php 
                                        if ($order['status'] == 'Pending') echo 'Preparing';
                                        elseif ($order['status'] == 'Preparing') echo 'Ready';
                                        elseif ($order['status'] == 'Ready') echo 'Delivered';
                                    ?>">
                                    <button type="submit" name="update_status" class="btn-update">
                                        <i class="fas fa-arrow-right"></i>
                                        <?php 
                                            if ($order['status'] == 'Pending') echo 'Start Preparing';
                                            elseif ($order['status'] == 'Preparing') echo 'Mark as Ready';
                                            elseif ($order['status'] == 'Ready') echo 'Mark as Delivered';
                                        ?>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-success"><i class="fas fa-check-circle"></i> Completed</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include_once '../components/footer.php'; ?>