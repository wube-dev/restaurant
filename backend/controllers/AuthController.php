<?php
// ============================================================
// Auth Controller - Handles all authentication logic
// ============================================================

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/AuthService.php';

class AuthController {
    private $authService;
    
    public function __construct() {
        global $conn;
        $this->authService = new AuthService($conn);
    }
    
    // Handle login
    public function login() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || empty($data['email']) || empty($data['password'])) {
            return $this->jsonResponse(false, 'Email and password required');
        }
        
        $result = $this->authService->login($data['email'], $data['password']);
        
        if ($result['success']) {
            return $this->jsonResponse(true, 'Login successful', [
                'redirect' => $result['redirect'],
                'role' => $result['role']
            ]);
        }
        
        return $this->jsonResponse(false, $result['message']);
    }
    
    // Handle logout
    public function logout() {
        $result = $this->authService->logout();
        return $this->jsonResponse($result['success'], $result['message']);
    }
    
    // Handle registration
    public function register() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            return $this->jsonResponse(false, 'All fields required');
        }
        
        $result = $this->authService->register(
            $data['name'],
            $data['email'],
            $data['phone'] ?? '',
            $data['password']
        );
        
        return $this->jsonResponse($result['success'], $result['message']);
    }
    
    // Check if user is logged in
    public function checkAuth() {
        $isLoggedIn = $this->authService->isLoggedIn();
        $user = $this->authService->getCurrentUser();
        
        return $this->jsonResponse($isLoggedIn, $isLoggedIn ? 'Authenticated' : 'Not authenticated', [
            'logged_in' => $isLoggedIn,
            'user' => $user
        ]);
    }
    
    // JSON response helper
    private function jsonResponse($success, $message, $data = null) {
        header('Content-Type: application/json');
        $response = [
            'status' => $success ? 'success' : 'error',
            'message' => $message
        ];
        if ($data) {
            $response['data'] = $data;
        }
        echo json_encode($response);
        exit();
    }
}
?>