<?php
// ============================================================
// Auth Middleware - Handles authentication and authorization
// ============================================================

class AuthMiddleware {
    
    // Start session safely
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    // Check if user is logged in
    public static function isLoggedIn() {
        self::startSession();
        return isset($_SESSION['user_id']) && isset($_SESSION['logged_in']);
    }
    
    // Check login (alias for isLoggedIn)
    public static function checkLogin() {
        return self::isLoggedIn();
    }
    
    // Require login - redirect if not logged in
    public static function requireLogin() {
        self::startSession();
        if (!self::isLoggedIn()) {
            header('Location: /restaurant/frontend/pages/login.php');
            exit;
        }
        return true;
    }
    
    // Check if user has specific role
    public static function requireRole($requiredRole) {
        self::requireLogin();
        
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== $requiredRole) {
            header('Location: /restaurant/frontend/pages/unauthorized.php');
            exit;
        }
        return true;
    }
    
    // Get current user data
    public static function getCurrentUser() {
        self::startSession();
        
        if (self::isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
                'email' => $_SESSION['user_email'],
                'role' => $_SESSION['role']
            ];
        }
        return null;
    }
    
    // Logout user
    public static function logout() {
        self::startSession();
        
        // Clear all session variables
        $_SESSION = array();
        
        // Destroy the session
        session_destroy();
        
        return true;
    }
    
    // Check if user is admin
    public static function isAdmin() {
        $user = self::getCurrentUser();
        return $user && $user['role'] === 'admin';
    }
    
    // Check if user is staff
    public static function isStaff() {
        $user = self::getCurrentUser();
        return $user && $user['role'] === 'staff';
    }
    
    // Check if user is customer
    public static function isCustomer() {
        $user = self::getCurrentUser();
        return $user && $user['role'] === 'customer';
    }
    
    // Redirect to login if not logged in
    public static function redirectToLogin() {
        if (!self::isLoggedIn()) {
            header('Location: /restaurant/frontend/pages/login.php');
            exit;
        }
    }
    
    // Redirect based on role
    public static function redirectBasedOnRole() {
        self::startSession();
        
        if (!self::isLoggedIn()) {
            return;
        }
        
        $role = $_SESSION['role'];
        
        switch($role) {
            case 'admin':
                header('Location: /restaurant/frontend/pages/admin-dashboard.php');
                exit;
            case 'staff':
                header('Location: /restaurant/frontend/pages/staff-dashboard.php');
                exit;
            default:
                header('Location: /restaurant/frontend/pages/index.php');
                exit;
        }
    }
}
?>