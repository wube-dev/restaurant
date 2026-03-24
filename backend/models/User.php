<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Find user by email
    public function findByEmail($email) {
        $query = "SELECT * FROM users WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $user;
    }
    
    // Create staff member with role
    public function createStaff($name, $email, $phone, $password, $role = 'staff') {
        // Check if email exists
        if ($this->findByEmail($email)) {
            return ['success' => false, 'message' => 'Email already exists'];
        }
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO users (name, email, phone, password, role) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $phone, $hashedPassword, $role);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return ['success' => true, 'message' => 'Staff member added successfully'];
        }
        
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Failed to add staff member'];
    }
    
    // Update user role (promote/demote)
    public function updateRole($userId, $newRole) {
        // Prevent demoting the last admin
        if ($newRole !== 'admin') {
            $adminCount = $this->countAdmins();
            $user = $this->getById($userId);
            
            if ($user && $user['role'] === 'admin' && $adminCount <= 1) {
                return ['success' => false, 'message' => 'Cannot demote the only admin account'];
            }
        }
        
        $query = "UPDATE users SET role = ? WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $newRole, $userId);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            $action = $newRole == 'admin' ? 'promoted to Admin' : 'demoted to Staff';
            return ['success' => true, 'message' => 'User ' . $action . ' successfully'];
        }
        
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Failed to update user role'];
    }
    
    // Count admin users
    public function countAdmins() {
        $query = "SELECT COUNT(*) as count FROM users WHERE role = 'admin'";
        $result = mysqli_query($this->conn, $query);
        $row = mysqli_fetch_assoc($result);
        return $row['count'];
    }
    
    // Get all staff members (including admins)
    public function getAllStaff() {
        $query = "SELECT id, name, email, phone, role, created_at 
                  FROM users 
                  WHERE role IN ('admin', 'staff') 
                  ORDER BY role DESC, name";
        
        $result = mysqli_query($this->conn, $query);
        
        $staff = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $staff[] = $row;
        }
        
        return $staff;
    }
    
    // Get all users
    public function getAllUsers() {
        $query = "SELECT id, name, email, phone, role, created_at 
                  FROM users 
                  ORDER BY created_at DESC";
        
        $result = mysqli_query($this->conn, $query);
        
        $users = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
        
        return $users;
    }
    
    // Delete user
    public function delete($id) {
        // Prevent deleting the last admin
        $user = $this->getById($id);
        if ($user && $user['role'] === 'admin') {
            $adminCount = $this->countAdmins();
            if ($adminCount <= 1) {
                return ['success' => false, 'message' => 'Cannot delete the only admin account'];
            }
        }
        
        $query = "DELETE FROM users WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return ['success' => true, 'message' => 'User deleted successfully'];
        }
        
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Failed to delete user'];
    }
    
    // Get user by ID
    public function getById($id) {
        $query = "SELECT id, name, email, phone, role, created_at FROM users WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $user;
    }
    
    // Login user
    public function login($email, $password) {
        $user = $this->findByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            return [
                'success' => true,
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ]
            ];
        }
        
        return ['success' => false, 'message' => 'Invalid email or password'];
    }
}
?>