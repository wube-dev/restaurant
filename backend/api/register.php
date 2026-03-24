<?php
// ============================================================
// Registration Service
// Chapter 7 - Functions / Methods
// Handles user registration business logic
// ============================================================

// Include database connection
require_once __DIR__ . '/../config/database.php';

class RegistrationService {
    private $conn;
    
    // ============================================================
    // Constructor - Initialize database connection
    // ============================================================
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // ============================================================
    // Register new user
    // Parameters: name, email, phone, password
    // Returns: array with success status and message
    // ============================================================
    public function registerUser($name, $email, $phone, $password) {
        
        // Step 1: Validate input data
        $validation = $this->validateInput($name, $email, $password);
        if (!$validation['valid']) {
            return $validation;
        }
        
        // Step 2: Check if email already exists
        if ($this->emailExists($email)) {
            return [
                'success' => false,
                'message' => 'Email already registered'
            ];
        }
        
        // Step 3: Hash password for security
        $hashedPassword = $this->hashPassword($password);
        
        // Step 4: Insert user into database
        $result = $this->insertUser($name, $email, $phone, $hashedPassword);
        
        // Step 5: Log registration attempt
        $this->logRegistration($email, $result);
        
        return $result;
    }
    
    // ============================================================
    // Validate user input
    // ============================================================
    private function validateInput($name, $email, $password) {
        // Check required fields
        if (empty($name) || empty($email) || empty($password)) {
            return [
                'valid' => false,
                'message' => 'Name, email and password are required'
            ];
        }
        
        // Validate name length
        if (strlen($name) < 2) {
            return [
                'valid' => false,
                'message' => 'Name must be at least 2 characters'
            ];
        }
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'valid' => false,
                'message' => 'Invalid email format'
            ];
        }
        
        // Validate password length
        if (strlen($password) < 6) {
            return [
                'valid' => false,
                'message' => 'Password must be at least 6 characters'
            ];
        }
        
        return ['valid' => true];
    }
    
    // ============================================================
    // Check if email already exists in database
    // ============================================================
    private function emailExists($email) {
        $query = "SELECT id FROM users WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        
        $exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
        
        return $exists;
    }
    
    // ============================================================
    // Hash password using bcrypt
    // ============================================================
    private function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    
    // ============================================================
    // Insert user into database
    // ============================================================
    private function insertUser($name, $email, $phone, $hashedPassword) {
        $query = "INSERT INTO users (name, email, phone, password, role) 
                  VALUES (?, ?, ?, ?, 'customer')";
        
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $hashedPassword);
        
        if (mysqli_stmt_execute($stmt)) {
            $userId = mysqli_insert_id($this->conn);
            mysqli_stmt_close($stmt);
            
            return [
                'success' => true,
                'message' => 'Registration successful! Please login.',
                'user_id' => $userId
            ];
        }
        
        mysqli_stmt_close($stmt);
        return [
            'success' => false,
            'message' => 'Registration failed. Please try again.'
        ];
    }
    
    // ============================================================
    // Log registration attempt
    // Chapter 3 - File handling
    // ============================================================
    private function logRegistration($email, $result) {
        $logFile = __DIR__ . '/../logs/registration.log';
        
        // Create logs directory if it doesn't exist
        $logDir = dirname($logFile);
        if (!file_exists($logDir)) {
            mkdir($logDir, 0777, true);
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $status = $result['success'] ? 'SUCCESS' : 'FAILED';
        $message = $result['message'];
        
        $logEntry = "[$timestamp] $status - Email: $email - Message: $message\n";
        
        file_put_contents($logFile, $logEntry, FILE_APPEND);
    }
    
    // ============================================================
    // Get user by ID
    // ============================================================
    public function getUserById($userId) {
        $query = "SELECT id, name, email, phone, role, created_at 
                  FROM users WHERE id = ? LIMIT 1";
        
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        
        return $user;
    }
    
    // ============================================================
    // Get all users (for admin)
    // ============================================================
    public function getAllUsers($limit = 100) {
        $query = "SELECT id, name, email, phone, role, created_at 
                  FROM users ORDER BY created_at DESC LIMIT ?";
        
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $limit);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        $users = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
        
        mysqli_stmt_close($stmt);
        return $users;
    }
    
    // ============================================================
    // Update user profile
    // ============================================================
    public function updateUser($userId, $name, $phone) {
        $query = "UPDATE users SET name = ?, phone = ? WHERE id = ?";
        
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "ssi", $name, $phone, $userId);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return [
                'success' => true,
                'message' => 'Profile updated successfully'
            ];
        }
        
        mysqli_stmt_close($stmt);
        return [
            'success' => false,
            'message' => 'Failed to update profile'
        ];
    }
    
    // ============================================================
    // Change password
    // ============================================================
    public function changePassword($userId, $oldPassword, $newPassword) {
        // First verify old password
        $query = "SELECT password FROM users WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        
        if (!$user || !password_verify($oldPassword, $user['password'])) {
            return [
                'success' => false,
                'message' => 'Current password is incorrect'
            ];
        }
        
        // Validate new password
        if (strlen($newPassword) < 6) {
            return [
                'success' => false,
                'message' => 'New password must be at least 6 characters'
            ];
        }
        
        // Update password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $query = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $hashedPassword, $userId);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return [
                'success' => true,
                'message' => 'Password changed successfully'
            ];
        }
        
        mysqli_stmt_close($stmt);
        return [
            'success' => false,
            'message' => 'Failed to change password'
        ];
    }
}
?>