<?php
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

$page_title = "Manage Orders";
include_once '../components/header.php';

require_once __DIR__ . '/../../backend/models/Order.php';
$orderModel = new Order();
$orders = $orderModel->getAllActive();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderModel->updateStatus($_POST['order_id'], $_POST['new_status']);
    header('Location: staff-orders.php');
    exit;
}
?>

<style>
.orders-container {
    padding: 20px 0;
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
    border-color: #f39c12;
}

.order-header {
    background: rgba(243, 156, 18, 0.1);
    padding: 15px 20px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.order-body {
    padding: 20px;
}

.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.status-pending { background: #f39c12; color: #000; }
.status-preparing { background: #3498db; color: white; }
.status-ready { background: #27ae60; color: white; }
</style>

<div class="orders-container">
    <h1>Manage Orders</h1>
    <p class="lead">Update order status as they progress through the kitchen</p>
    <hr>
    
    <?php if (empty($orders)): ?>
        <div class="text-center p-5">
            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
            <h3>All orders completed!</h3>
            <p>No active orders at the moment.</p>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <strong>Order #<?php echo $order['id']; ?></strong>
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($order['customer_name']); ?>
                        </div>
                        <div class="col-md-3">
                            <i class="fas fa-clock"></i> <?php echo date('M d, H:i', strtotime($order['order_date'])); ?>
                        </div>
                        <div class="col-md-2 text-end">
                            <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                <?php echo $order['status']; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="order-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6>Order Items:</h6>
                            <?php foreach ($order['items'] as $item): ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><?php echo htmlspecialchars($item['food_name']); ?></span>
                                    <span>x<?php echo $item['quantity']; ?></span>
                                    <span>$<?php echo number_format($item['unit_price'] * $item['quantity'], 2); ?></span>
                                </div>
                            <?php endforeach; ?>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total:</span>
                                <span>$<?php echo number_format($order['total'], 2); ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6>Delivery Address:</h6>
                            <p><?php echo htmlspecialchars($order['address']); ?></p>
                            
                            <form method="POST">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <input type="hidden" name="new_status" value="<?php 
                                    if ($order['status'] == 'Pending') echo 'Preparing';
                                    elseif ($order['status'] == 'Preparing') echo 'Ready';
                                    elseif ($order['status'] == 'Ready') echo 'Delivered';
                                ?>">
                                <button type="submit" name="update_status" class="btn btn-primary-custom w-100">
                                    <i class="fas fa-arrow-right"></i>
                                    <?php 
                                        if ($order['status'] == 'Pending') echo 'Start Preparing';
                                        elseif ($order['status'] == 'Preparing') echo 'Mark as Ready';
                                        elseif ($order['status'] == 'Ready') echo 'Mark as Delivered';
                                    ?>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include_once '../components/footer.php'; ?>