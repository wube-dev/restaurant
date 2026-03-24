<?php
// ============================================================
// Auth Service - Handles authentication business logic
// ============================================================

require_once __DIR__ . '/../models/User.php';

class AuthService {
    private $userModel;
    
    public function __construct($db_connection) {
        $this->userModel = new User($db_connection);
    }
    
    // Login user
    public function login($email, $password) {
        $result = $this->userModel->login($email, $password);
        
        if ($result['success']) {
            // Start session if not already started
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['user_name'] = $result['user']['name'];
            $_SESSION['user_email'] = $result['user']['email'];
            $_SESSION['role'] = $result['user']['role'];
            $_SESSION['logged_in'] = true;
            
            // Determine redirect URL based on role
            $redirect = $this->getRedirectUrl($result['user']['role']);
            
            return [
                'success' => true,
                'message' => 'Login successful',
                'redirect' => $redirect,
                'role' => $result['user']['role']
            ];
        }
        
        return $result;
    }
    
    // Logout user
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Clear session variables (ONLY session, NOT localStorage)
        $_SESSION = array();
        
        // Delete session cookie
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        
        // Destroy session
        session_destroy();
        
        return [
            'success' => true,
            'message' => 'Logged out successfully'
            // Note: localStorage is NOT cleared - cart persists
        ];
    }
    
    // Register user
    public function register($name, $email, $phone, $password) {
        return $this->userModel->register($name, $email, $phone, $password);
    }
    
    // Check if user is logged in
    public function isLoggedIn() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']) && isset($_SESSION['logged_in']);
    }
    
    // Get current user
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['role']
        ];
    }
    
    // Get redirect URL based on role
    private function getRedirectUrl($role) {
        switch($role) {
            case 'admin':
                return '/restaurant/frontend/pages/admin-dashboard.php';
            case 'staff':
                return '/restaurant/frontend/pages/staff-dashboard.php';
            default:
                return '/restaurant/frontend/pages/index.php';
        }
    }
}
?>