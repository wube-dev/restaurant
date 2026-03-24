<?php
// ============================================================
// Admin - All Orders + Archive
// Chapter 4.3 - Retrieve all orders with JOIN
// Chapter 4.5 - Archive old delivered orders
// Chapter 2.5 - foreach loops
// ============================================================
session_start();
require_once __DIR__ . "/../../backend/config/constants.php";
require_once __DIR__ . "/../../backend/config/database.php";
require_once __DIR__ . "/../../backend/middleware/AuthMiddleware.php";
require_once __DIR__ . "/../../backend/models/Order.php";

AuthMiddleware::requireRole(ROLE_ADMIN);

$order_model = new Order($conn);
$message = ""; $msg_type = "";

// Trigger archiving from GET
if (isset($_GET["action"]) && $_GET["action"] === "archive") {
    $count   = $order_model->archiveOldOrders();
    $message = "Archived " . $count . " old order(s) older than 3 months.";
    $msg_type = "success";
}

$orders  = $order_model->getAllActive();
$counts  = $order_model->countByStatus();
$page_title = "All Orders";
require_once __DIR__ . "/../components/header.php";
?>
<div class="page-container">
    <div class="page-header">
        <h1>All Orders</h1>
        <p>Monitor and manage every customer order</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $msg_type; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <!-- Status summary -->
    <div style="display:flex; gap:0.8rem; flex-wrap:wrap; margin-bottom:1.2rem;">
        <?php foreach([STATUS_PENDING=>"#F57F17",STATUS_PREPARING=>"#1565C0",STATUS_READY=>"#6A1B9A",STATUS_DELIVERED=>"#2E7D32"] as $s=>$c): ?>
        <div style="background:#fff;border-radius:8px;padding:0.6rem 1rem;border-top:3px solid <?php echo $c; ?>;min-width:110px;text-align:center;box-shadow:0 1px 6px rgba(0,0,0,.08);">
            <div style="font-size:1.3rem;font-weight:800;color:<?php echo $c; ?>;"><?php echo $counts[$s]; ?></div>
            <div style="font-size:0.78rem;color:#666;"><?php echo $s; ?></div>
        </div>
        <?php endforeach; ?>
        <a href="admin-orders.php?action=archive" class="btn btn-outline" style="margin-left:auto;align-self:center;"
           onclick="return confirm('Archive all delivered orders older than 3 months?')">
            🗄 Archive Old Orders
        </a>
    </div>

    <div class="card">
        <div class="card-title">Active Orders (<?php echo count($orders); ?>)</div>
        <?php if (empty($orders)): ?>
            <p style="text-align:center;color:#888;padding:1.5rem;">No active orders.</p>
        <?php else: ?>
        <div class="table-wrapper">
            <table class="table">
                <thead><tr><th>#</th><th>Customer</th><th>Items</th><th>Address</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong>#<?php echo $order["order_id"]; ?></strong></td>
                        <td><?php echo htmlspecialchars($order["customer_name"]); ?><br>
                            <span style="font-size:0.78rem;color:#888;"><?php echo htmlspecialchars($order["customer_phone"] ?? ""); ?></span></td>
                        <td><?php foreach($order["items"] as $i): ?>
                            <div style="font-size:0.82rem;"><?php echo htmlspecialchars($i["food_name"]); ?> ×<?php echo $i["quantity"]; ?></div>
                            <?php endforeach; ?></td>
                        <td style="font-size:0.82rem;max-width:120px;"><?php echo htmlspecialchars($order["address"]); ?></td>
                        <td style="font-size:0.78rem;color:#888;"><?php echo date("M d H:i",strtotime($order["order_date"])); ?></td>
                        <td><span class="badge badge-<?php echo strtolower($order["status"]); ?>"><?php echo $order["status"]; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . "/../components/footer.php"; ?>
