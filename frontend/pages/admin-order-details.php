<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Get order ID from URL
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    header('Location: admin-orders.php');
    exit;
}

$page_title = "Order Details #" . $order_id;
include_once '../components/header.php';

require_once __DIR__ . '/../../backend/models/Order.php';
require_once __DIR__ . '/../../backend/config/database.php';

$orderModel = new Order();
$order = $orderModel->getDetails($order_id);

if (!$order) {
    echo '<div class="alert alert-danger">Order not found!</div>';
    include_once '../components/footer.php';
    exit;
}
?>

<style>
.order-details-container {
    padding: 20px 0;
}

/* Order Header Card */
.order-header-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 25px;
}

.order-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 0.9rem;
    font-weight: 600;
}

.status-pending {
    background: rgba(243, 156, 18, 0.2);
    color: #f39c12;
    border: 1px solid rgba(243, 156, 18, 0.3);
}

.status-preparing {
    background: rgba(52, 152, 219, 0.2);
    color: #3498db;
    border: 1px solid rgba(52, 152, 219, 0.3);
}

.status-ready {
    background: rgba(46, 204, 113, 0.2);
    color: #2ecc71;
    border: 1px solid rgba(46, 204, 113, 0.3);
}

.status-delivered {
    background: rgba(149, 165, 166, 0.2);
    color: #95a5a6;
    border: 1px solid rgba(149, 165, 166, 0.3);
}

/* Info Cards */
.info-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 20px;
    height: 100%;
}

.info-card h5 {
    color: #ff6b35;
    margin-bottom: 15px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    padding-bottom: 10px;
}

.info-item {
    display: flex;
    margin-bottom: 12px;
    padding: 8px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.info-label {
    width: 100px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.7);
}

.info-value {
    flex: 1;
    color: white;
}

/* Items Table */
.items-table-container {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    overflow: hidden;
    margin-top: 20px;
}

.items-table {
    width: 100%;
    border-collapse: collapse;
}

.items-table thead th {
    background: rgba(255, 107, 53, 0.15);
    color: #ff6b35;
    padding: 12px;
    text-align: left;
    font-weight: 600;
    border-bottom: 2px solid rgba(255, 107, 53, 0.3);
}

.items-table tbody td {
    padding: 12px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    color: rgba(255, 255, 255, 0.9);
}

.items-table tbody tr:hover {
    background: rgba(255, 107, 53, 0.05);
}

.order-total {
    background: rgba(255, 107, 53, 0.1);
    padding: 15px;
    text-align: right;
    font-size: 1.2rem;
    font-weight: bold;
}

.order-total span {
    color: #ff6b35;
    font-size: 1.3rem;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 25px;
}

.btn-back {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    padding: 10px 25px;
    border-radius: 30px;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-back:hover {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}

.btn-update-status {
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border: none;
    color: white;
    padding: 10px 25px;
    border-radius: 30px;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-update-status:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4);
    color: white;
}

/* Payment Info */
.payment-info {
    background: rgba(46, 204, 113, 0.1);
    border: 1px solid rgba(46, 204, 113, 0.2);
    border-radius: 15px;
    padding: 15px;
    margin-top: 20px;
}

.payment-status-paid {
    background: rgba(46, 204, 113, 0.2);
    color: #2ecc71;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.payment-status-pending {
    background: rgba(243, 156, 18, 0.2);
    color: #f39c12;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

/* Responsive */
@media (max-width: 768px) {
    .info-item {
        flex-direction: column;
    }
    
    .info-label {
        width: 100%;
        margin-bottom: 5px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .action-buttons a {
        text-align: center;
    }
    
    .items-table {
        font-size: 0.8rem;
    }
    
    .items-table thead th,
    .items-table tbody td {
        padding: 8px;
    }
}
</style>

<div class="order-details-container">
    <div class="row mb-4">
        <div class="col-12">
            <h1><i class="fas fa-receipt"></i> Order Details</h1>
            <p class="text-white-50">View complete order information</p>
        </div>
    </div>
    
    <!-- Order Header -->
    <div class="order-header-card">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="mb-0">Order #<?php echo $order['id']; ?></h3>
                <p class="text-white-50 mb-0 mt-2">
                    <i class="fas fa-calendar-alt"></i> 
                    <?php echo date('F d, Y - h:i A', strtotime($order['order_date'])); ?>
                </p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <span class="order-status status-<?php echo strtolower($order['status']); ?>">
                    <i class="fas fa-<?php 
                        echo $order['status'] == 'Pending' ? 'clock' : 
                            ($order['status'] == 'Preparing' ? 'cooking' : 
                            ($order['status'] == 'Ready' ? 'check-circle' : 'truck')); 
                    ?>"></i>
                    <?php echo $order['status']; ?>
                </span>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Customer Information -->
        <div class="col-md-6 mb-4">
            <div class="info-card">
                <h5><i class="fas fa-user"></i> Customer Information</h5>
                <div class="info-item">
                    <div class="info-label">Name:</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email:</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['email']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Phone:</div>
                    <div class="info-value"><?php echo $order['phone'] ? htmlspecialchars($order['phone']) : 'Not provided'; ?></div>
                </div>
            </div>
        </div>
        
        <!-- Delivery Information -->
        <div class="col-md-6 mb-4">
            <div class="info-card">
                <h5><i class="fas fa-truck"></i> Delivery Information</h5>
                <div class="info-item">
                    <div class="info-label">Address:</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['address']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Order Date:</div>
                    <div class="info-value"><?php echo date('F d, Y', strtotime($order['order_date'])); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Order Time:</div>
                    <div class="info-value"><?php echo date('h:i A', strtotime($order['order_date'])); ?></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Payment Information -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="info-card">
                <h5><i class="fas fa-credit-card"></i> Payment Information</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-label">Payment Method:</div>
                            <div class="info-value">
                                <?php 
                                $payment_method = isset($order['payment_method']) ? $order['payment_method'] : 'COD';
                                echo $payment_method == 'COD' ? 'Cash on Delivery' : 'Bank Transfer'; 
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-label">Payment Status:</div>
                            <div class="info-value">
                                <?php 
                                $payment_status = isset($order['payment_status']) ? $order['payment_status'] : 'Pending';
                                $status_class = $payment_status == 'Paid' ? 'payment-status-paid' : 'payment-status-pending';
                                ?>
                                <span class="<?php echo $status_class; ?>">
                                    <i class="fas fa-<?php echo $payment_status == 'Paid' ? 'check-circle' : 'clock'; ?>"></i>
                                    <?php echo $payment_status; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Order Items -->
    <h4 class="mb-3"><i class="fas fa-shopping-cart"></i> Order Items</h4>
    <div class="items-table-container">
        <table class="items-table">
            <thead>
                32
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach ($order['items'] as $item): 
                        $subtotal = $item['quantity'] * $item['unit_price'];
                        $total += $subtotal;
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['food_name']); ?></td>
                            <td>x<?php echo $item['quantity']; ?></td>
                            <td>$<?php echo number_format($item['unit_price'], 2); ?></td>
                            <td>$<?php echo number_format($subtotal, 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="order-total">
                Total Amount: <span>$<?php echo number_format($total, 2); ?></span>
            </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="admin-orders.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
        <?php if ($order['status'] != 'Delivered'): ?>
            <a href="admin-update-order.php?id=<?php echo $order['id']; ?>" class="btn-update-status">
                <i class="fas fa-edit"></i> Update Status
            </a>
        <?php endif; ?>
    </div>
</div>

<?php include_once '../components/footer.php'; ?>