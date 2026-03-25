<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    header('Location: admin-orders.php');
    exit;
}

$page_title = "Update Order #" . $order_id;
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

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    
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
        header('Location: admin-order-details.php?id=' . $order_id);
        exit;
    } else {
        $error = $result['message'];
    }
}

// Status flow
$statusFlow = [
    'Pending' => ['Preparing', 'Ready', 'Delivered'],
    'Preparing' => ['Ready', 'Delivered'],
    'Ready' => ['Delivered'],
    'Delivered' => []
];
?>

<style>
.update-container {
    padding: 20px 0;
}

.update-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 30px;
    max-width: 600px;
    margin: 0 auto;
}

.current-status {
    text-align: center;
    margin-bottom: 30px;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 25px;
    border-radius: 30px;
    font-size: 1rem;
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

.status-option {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    padding: 15px;
    margin-bottom: 15px;
    cursor: pointer;
    transition: all 0.3s;
}

.status-option:hover {
    background: rgba(255, 107, 53, 0.1);
    border-color: #ff6b35;
}

.status-option input {
    margin-right: 10px;
}

.status-option label {
    cursor: pointer;
    font-weight: 500;
    margin: 0;
}

.status-description {
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.6);
    margin-left: 25px;
    margin-top: 5px;
}

.btn-update {
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border: none;
    color: white;
    padding: 12px 30px;
    border-radius: 30px;
    font-weight: 600;
    width: 100%;
    margin-top: 20px;
    transition: all 0.3s;
}

.btn-update:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4);
}

.btn-back {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    padding: 10px 25px;
    border-radius: 30px;
    text-decoration: none;
    display: inline-block;
    margin-top: 20px;
    text-align: center;
}

.btn-back:hover {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}
</style>

<div class="update-container">
    <div class="update-card">
        <h2 class="text-center mb-4">Update Order Status</h2>
        <p class="text-center text-white-50 mb-4">Order #<?php echo $order['id']; ?></p>
        
        <div class="current-status">
            <p class="mb-2">Current Status:</p>
            <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                <i class="fas fa-<?php 
                    echo $order['status'] == 'Pending' ? 'clock' : 
                        ($order['status'] == 'Preparing' ? 'cooking' : 
                        ($order['status'] == 'Ready' ? 'check-circle' : 'truck')); 
                ?>"></i>
                <?php echo $order['status']; ?>
            </span>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($statusFlow[$order['status']])): ?>
            <form method="POST">
                <p class="mb-3">Select New Status:</p>
                
                <?php foreach ($statusFlow[$order['status']] as $status): ?>
                    <div class="status-option">
                        <input type="radio" name="status" id="status_<?php echo $status; ?>" value="<?php echo $status; ?>" required>
                        <label for="status_<?php echo $status; ?>">
                            <strong><?php echo $status; ?></strong>
                        </label>
                        <div class="status-description">
                            <?php 
                                if ($status == 'Preparing') echo 'Order is being prepared in the kitchen.';
                                elseif ($status == 'Ready') echo 'Order is ready for pickup/delivery.';
                                elseif ($status == 'Delivered') echo 'Order has been delivered to customer.';
                            ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <button type="submit" name="update_status" class="btn-update">
                    <i class="fas fa-save"></i> Update Status
                </button>
            </form>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-check-circle"></i> This order is already completed.
            </div>
        <?php endif; ?>
        
        <div class="text-center">
            <a href="admin-order-details.php?id=<?php echo $order['id']; ?>" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to Order Details
            </a>
        </div>
    </div>
</div>

<?php include_once '../components/footer.php'; ?>