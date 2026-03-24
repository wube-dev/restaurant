<?php
require_once __DIR__ . '/../config/database.php';

class Food {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Fixed upload image method
    public function uploadImage($file) {
        $uploadDir = __DIR__ . '/../uploads/';
        
        // Create directory if not exists
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Debug: Log upload attempt
        error_log("Upload attempt - File: " . print_r($file, true));
        
        // Check if file was uploaded
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            error_log("Upload error: " . ($file['error'] ?? 'No file'));
            return null;
        }
        
        // Check file size (max 2MB)
        if ($file['size'] > 2 * 1024 * 1024) {
            error_log("File too large: " . $file['size']);
            return null;
        }
        
        // Check file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
        $fileType = mime_content_type($file['tmp_name']);
        
        if (!in_array($fileType, $allowedTypes)) {
            error_log("Invalid file type: " . $fileType);
            return null;
        }
        
        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $uploadFile = $uploadDir . $filename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $uploadFile)) {
            error_log("File uploaded successfully: " . $filename);
            return $filename;
        } else {
            error_log("Failed to move uploaded file");
            return null;
        }
    }
    
    // Create new food item with image
    public function create($name, $description, $price, $imageFile = null) {
        $imageName = null;
        
        // Upload image if provided
        if ($imageFile && $imageFile['error'] === UPLOAD_ERR_OK) {
            $imageName = $this->uploadImage($imageFile);
        }
        
        $query = "INSERT INTO food_items (name, description, price, image, is_available) 
                  VALUES (?, ?, ?, ?, 1)";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "ssds", $name, $description, $price, $imageName);
        
        if (mysqli_stmt_execute($stmt)) {
            $id = mysqli_insert_id($this->conn);
            mysqli_stmt_close($stmt);
            return [
                'success' => true,
                'message' => 'Food item added successfully',
                'id' => $id,
                'image' => $imageName
            ];
        }
        
        mysqli_stmt_close($stmt);
        return [
            'success' => false,
            'message' => 'Failed to add food item'
        ];
    }
    
    // Get all food items
    public function getAll($availableOnly = false) {
        $query = "SELECT * FROM food_items";
        if ($availableOnly) {
            $query .= " WHERE is_available = 1";
        }
        $query .= " ORDER BY name";
        
        $result = mysqli_query($this->conn, $query);
        $items = [];
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $items[] = $row;
            }
        }
        return $items;
    }
    
    // Get available items
    public function getAvailableItems() {
        return $this->getAll(true);
    }
    
    // Get by ID
    public function getById($id) {
        $query = "SELECT * FROM food_items WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $item = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $item;
    }
    
    // Update food item
    public function update($id, $name, $description, $price, $imageFile = null) {
        $imageName = null;
        
        // Upload new image if provided
        if ($imageFile && $imageFile['error'] === UPLOAD_ERR_OK) {
            $imageName = $this->uploadImage($imageFile);
            
            // Delete old image
            $oldItem = $this->getById($id);
            if ($oldItem && $oldItem['image']) {
                $oldImagePath = __DIR__ . '/../uploads/' . $oldItem['image'];
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
        }
        
        if ($imageName) {
            $query = "UPDATE food_items SET name=?, description=?, price=?, image=? WHERE id=?";
            $stmt = mysqli_prepare($this->conn, $query);
            mysqli_stmt_bind_param($stmt, "ssdsi", $name, $description, $price, $imageName, $id);
        } else {
            $query = "UPDATE food_items SET name=?, description=?, price=? WHERE id=?";
            $stmt = mysqli_prepare($this->conn, $query);
            mysqli_stmt_bind_param($stmt, "ssdi", $name, $description, $price, $id);
        }
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return ['success' => true, 'message' => 'Food item updated successfully'];
        }
        
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Failed to update food item'];
    }
    
    // Delete food item
    public function delete($id) {
        $item = $this->getById($id);
        
        $query = "DELETE FROM food_items WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            
            // Delete image file
            if ($item && $item['image']) {
                $imagePath = __DIR__ . '/../uploads/' . $item['image'];
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            
            return ['success' => true, 'message' => 'Food item deleted successfully'];
        }
        
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Failed to delete food item'];
    }
    
    // Toggle availability
    public function toggleAvailability($id) {
        $item = $this->getById($id);
        if (!$item) {
            return ['success' => false, 'message' => 'Food item not found'];
        }
        
        $newStatus = $item['is_available'] ? 0 : 1;
        $query = "UPDATE food_items SET is_available = ? WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $newStatus, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return ['success' => true, 'message' => $newStatus ? 'Food is now available' : 'Food is now hidden'];
        }
        
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Failed to update availability'];
    }
    
    // Count all food items
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM food_items";
        $result = mysqli_query($this->conn, $query);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
}
?>