<?php
// ============================================================
// Order Model - Handles all order database operations
// ============================================================

require_once __DIR__ . '/../config/database.php';

class Order {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Get all active orders (Pending, Preparing, Ready) - for staff dashboard
    public function getAllActive() {
        $query = "SELECT o.*, u.name as customer_name, u.phone, u.email,
                  (SELECT SUM(quantity * unit_price) FROM order_items WHERE order_id = o.id) as total
                  FROM orders o 
                  JOIN users u ON o.user_id = u.id 
                  WHERE o.status != 'Delivered' 
                  ORDER BY FIELD(o.status, 'Pending', 'Preparing', 'Ready'), o.order_date ASC";
        
        $result = mysqli_query($this->conn, $query);
        
        $orders = [];
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                // Get order items
                $items_query = "SELECT oi.*, f.name as food_name 
                               FROM order_items oi 
                               JOIN food_items f ON oi.food_id = f.id 
                               WHERE oi.order_id = ?";
                $items_stmt = mysqli_prepare($this->conn, $items_query);
                mysqli_stmt_bind_param($items_stmt, "i", $row['id']);
                mysqli_stmt_execute($items_stmt);
                $items_result = mysqli_stmt_get_result($items_stmt);
                
                $items = [];
                while ($item = mysqli_fetch_assoc($items_result)) {
                    $items[] = $item;
                }
                mysqli_stmt_close($items_stmt);
                
                $row['items'] = $items;
                $orders[] = $row;
            }
        }
        
        return $orders;
    }
    
    // Get orders by customer ID (Single method - no duplicate)
    public function getByCustomer($user_id) {
        $query = "SELECT o.*, 
                  (SELECT SUM(quantity * unit_price) FROM order_items WHERE order_id = o.id) as total
                  FROM orders o 
                  WHERE o.user_id = ? 
                  ORDER BY o.order_date DESC";
        
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        $orders = [];
        while ($row = mysqli_fetch_assoc($result)) {
            // Get order items
            $items_query = "SELECT oi.*, f.name as food_name 
                           FROM order_items oi 
                           JOIN food_items f ON oi.food_id = f.id 
                           WHERE oi.order_id = ?";
            $items_stmt = mysqli_prepare($this->conn, $items_query);
            mysqli_stmt_bind_param($items_stmt, "i", $row['id']);
            mysqli_stmt_execute($items_stmt);
            $items_result = mysqli_stmt_get_result($items_stmt);
            
            $items = [];
            while ($item = mysqli_fetch_assoc($items_result)) {
                $items[] = $item;
            }
            mysqli_stmt_close($items_stmt);
            
            $row['items'] = $items;
            $orders[] = $row;
        }
        
        mysqli_stmt_close($stmt);
        return $orders;
    }
    
    // Alias for getByCustomer (for consistency)
    public function getByUser($user_id) {
        return $this->getByCustomer($user_id);
    }
    
    // Get all orders (for admin)
    public function getAllOrders() {
        $query = "SELECT o.*, u.name as customer_name, u.email, u.phone,
                  (SELECT SUM(quantity * unit_price) FROM order_items WHERE order_id = o.id) as total
                  FROM orders o 
                  JOIN users u ON o.user_id = u.id 
                  ORDER BY o.order_date DESC";
        
        $result = mysqli_query($this->conn, $query);
        
        $orders = [];
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $orders[] = $row;
            }
        }
        
        return $orders;
    }
    
// Create new order with payment and phone
public function create($user_id, $address, $items, $payment_method = 'COD', $phone = null) {
    mysqli_begin_transaction($this->conn);
    
    try {
        // Update user phone if provided
        if ($phone) {
            $update_phone = "UPDATE users SET phone = ? WHERE id = ?";
            $phone_stmt = mysqli_prepare($this->conn, $update_phone);
            mysqli_stmt_bind_param($phone_stmt, "si", $phone, $user_id);
            mysqli_stmt_execute($phone_stmt);
            mysqli_stmt_close($phone_stmt);
        }
        
        // Insert order with payment info
        $query = "INSERT INTO orders (user_id, address, status, payment_method, payment_status) 
                  VALUES (?, ?, 'Pending', ?, 'Pending')";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "iss", $user_id, $address, $payment_method);
        mysqli_stmt_execute($stmt);
        $order_id = mysqli_insert_id($this->conn);
        mysqli_stmt_close($stmt);
        
        // Insert order items
        $query = "INSERT INTO order_items (order_id, food_id, quantity, unit_price) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $query);
        
        foreach ($items as $item) {
            $food_query = "SELECT price FROM food_items WHERE id = ?";
            $food_stmt = mysqli_prepare($this->conn, $food_query);
            mysqli_stmt_bind_param($food_stmt, "i", $item['food_id']);
            mysqli_stmt_execute($food_stmt);
            $food_result = mysqli_stmt_get_result($food_stmt);
            $food = mysqli_fetch_assoc($food_result);
            $price = $food['price'];
            mysqli_stmt_close($food_stmt);
            
            mysqli_stmt_bind_param($stmt, "iiid", $order_id, $item['food_id'], $item['quantity'], $price);
            mysqli_stmt_execute($stmt);
        }
        mysqli_stmt_close($stmt);
        
        mysqli_commit($this->conn);
        
        return [
            'success' => true,
            'order_id' => $order_id,
            'message' => 'Order placed successfully'
        ];
        
    } catch (Exception $e) {
        mysqli_rollback($this->conn);
        return [
            'success' => false,
            'message' => 'Failed to place order: ' . $e->getMessage()
        ];
    }
}
    
    // Update order status
    public function updateStatus($order_id, $status) {
        $valid_statuses = ['Pending', 'Preparing', 'Ready', 'Delivered'];
        
        if (!in_array($status, $valid_statuses)) {
            return [
                'success' => false,
                'message' => 'Invalid status'
            ];
        }
        
        $query = "UPDATE orders SET status = ? WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $status, $order_id);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return [
                'success' => true,
                'message' => 'Order status updated successfully'
            ];
        }
        
        mysqli_stmt_close($stmt);
        return [
            'success' => false,
            'message' => 'Failed to update order status'
        ];
    }
    
    // Count orders by status
    public function countByStatus() {
        $counts = [
            'Pending' => 0,
            'Preparing' => 0,
            'Ready' => 0,
            'Delivered' => 0
        ];
        
        $query = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
        $result = mysqli_query($this->conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                if (isset($counts[$row['status']])) {
                    $counts[$row['status']] = $row['count'];
                }
            }
        }
        
        return $counts;
    }
    
    // Get order statistics
    public function getStats() {
        $stats = [];
        
        // Total orders
        $query = "SELECT COUNT(*) as total FROM orders";
        $result = mysqli_query($this->conn, $query);
        $stats['total_orders'] = mysqli_fetch_assoc($result)['total'] ?? 0;
        
        // Pending orders
        $query = "SELECT COUNT(*) as pending FROM orders WHERE status = 'Pending'";
        $result = mysqli_query($this->conn, $query);
        $stats['pending_orders'] = mysqli_fetch_assoc($result)['pending'] ?? 0;
        
        // Today's revenue
        $query = "SELECT SUM(oi.quantity * oi.unit_price) as revenue 
                  FROM orders o 
                  JOIN order_items oi ON o.id = oi.order_id 
                  WHERE DATE(o.order_date) = CURDATE()";
        $result = mysqli_query($this->conn, $query);
        $stats['today_revenue'] = mysqli_fetch_assoc($result)['revenue'] ?? 0;
        
        // This month revenue
        $query = "SELECT SUM(oi.quantity * oi.unit_price) as revenue 
                  FROM orders o 
                  JOIN order_items oi ON o.id = oi.order_id 
                  WHERE MONTH(o.order_date) = MONTH(CURDATE()) 
                  AND YEAR(o.order_date) = YEAR(CURDATE())";
        $result = mysqli_query($this->conn, $query);
        $stats['month_revenue'] = mysqli_fetch_assoc($result)['revenue'] ?? 0;
        
        return $stats;
    }
    
    // Get order details by ID
    public function getDetails($order_id) {
        $query = "SELECT o.*, u.name as customer_name, u.email, u.phone
                  FROM orders o 
                  JOIN users u ON o.user_id = u.id 
                  WHERE o.id = ?";
        
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $order_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $order = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        
        if ($order) {
            // Get order items
            $items_query = "SELECT oi.*, f.name as food_name, f.image 
                           FROM order_items oi 
                           JOIN food_items f ON oi.food_id = f.id 
                           WHERE oi.order_id = ?";
            $items_stmt = mysqli_prepare($this->conn, $items_query);
            mysqli_stmt_bind_param($items_stmt, "i", $order_id);
            mysqli_stmt_execute($items_stmt);
            $items_result = mysqli_stmt_get_result($items_stmt);
            
            $items = [];
            while ($item = mysqli_fetch_assoc($items_result)) {
                $items[] = $item;
            }
            mysqli_stmt_close($items_stmt);
            
            $order['items'] = $items;
        }
        
        return $order;
    }
}
?>