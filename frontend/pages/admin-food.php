<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$page_title = "Manage Food Items";
include_once '../components/header.php';

require_once __DIR__ . '/../../backend/models/Food.php';
$foodModel = new Food();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            // Debug: Check if file was uploaded
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                echo "<script>console.log('File uploaded: " . $_FILES['image']['name'] . "');</script>";
            }
            
            $result = $foodModel->create(
                $_POST['name'],
                $_POST['description'],
                $_POST['price'],
                $_FILES['image'] ?? null
            );
            
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
            
            // Refresh page to show new item
            if ($result['success']) {
                echo '<script>setTimeout(function(){ window.location.reload(); }, 1500);</script>';
            }
            
        } elseif ($_POST['action'] === 'edit') {
            $result = $foodModel->update(
                $_POST['id'],
                $_POST['name'],
                $_POST['description'],
                $_POST['price'],
                $_FILES['image'] ?? null
            );
            
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
            
        } elseif ($_POST['action'] === 'delete') {
            $result = $foodModel->delete($_POST['id']);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
            
        } elseif ($_POST['action'] === 'toggle') {
            $result = $foodModel->toggleAvailability($_POST['id']);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'danger';
        }
    }
}

$foodItems = $foodModel->getAll();
?>

<style>
.food-management {
    padding: 20px;
}

.food-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.food-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.food-card:hover {
    transform: translateY(-5px);
    border-color: #ff6b35;
    box-shadow: 0 10px 30px rgba(255, 107, 53, 0.2);
}

.food-card-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    background: #1a1a1f;
}

.food-card-content {
    padding: 15px;
}

.food-card-title {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 8px;
    color: #ff6b35;
}

.food-card-description {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.85rem;
    line-height: 1.4;
    margin-bottom: 10px;
    min-height: 60px;
}

.food-card-price {
    font-size: 1.3rem;
    font-weight: 700;
    color: #ff6b35;
    margin-bottom: 15px;
}

.food-card-actions {
    display: flex;
    gap: 8px;
    justify-content: flex-end;
    flex-wrap: wrap;
}

.btn-sm {
    padding: 5px 12px;
    font-size: 0.85rem;
    border-radius: 20px;
}

.modal-content {
    background: #1a1a1f;
    color: white;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
}

.form-control {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    color: white;
    border-radius: 12px;
    padding: 10px 15px;
}

.form-control:focus {
    background: rgba(255,255,255,0.1);
    border-color: #ff6b35;
    color: white;
    box-shadow: 0 0 0 0.2rem rgba(255,107,53,0.25);
}

.current-image {
    max-width: 100px;
    border-radius: 10px;
    margin-top: 10px;
    border: 2px solid #ff6b35;
}

.image-preview {
    margin-top: 10px;
    padding: 10px;
    background: rgba(0,0,0,0.3);
    border-radius: 10px;
    text-align: center;
}

.btn-primary-custom {
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border: none;
    border-radius: 50px;
    padding: 10px 25px;
    font-weight: 600;
    transition: all 0.3s;
    color: white;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255,107,53,0.4);
    color: white;
}

.badge {
    padding: 5px 10px;
    border-radius: 20px;
}

.alert {
    border-radius: 12px;
}
</style>

<div class="food-management">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-utensils text-warning"></i> Food Items Management</h1>
            <p class="text-white-50">Add, edit, and manage your restaurant menu</p>
        </div>
        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addFoodModal">
            <i class="fas fa-plus"></i> Add New Food
        </button>
    </div>
    
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
            <i class="fas fa-<?php echo $messageType == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (empty($foodItems)): ?>
        <div class="text-center py-5">
            <i class="fas fa-utensils fa-4x text-white-50 mb-3"></i>
            <h4>No food items yet</h4>
            <p class="text-white-50">Click "Add New Food" to start building your menu</p>
        </div>
    <?php else: ?>
        <div class="food-grid">
            <?php foreach ($foodItems as $item): ?>
                <div class="food-card">
                    <?php 
                    $imagePath = '../../backend/uploads/' . $item['image'];
                    if ($item['image'] && file_exists('../../backend/uploads/' . $item['image'])): 
                    ?>
                        <img src="<?php echo $imagePath; ?>" class="food-card-image" alt="<?php echo $item['name']; ?>">
                    <?php else: ?>
                        <div class="food-card-image d-flex align-items-center justify-content-center bg-secondary">
                            <i class="fas fa-utensils fa-3x text-white-50"></i>
                            <span class="text-white-50 ms-2">No Image</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="food-card-content">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="food-card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                            <span class="badge <?php echo $item['is_available'] ? 'bg-success' : 'bg-danger'; ?>">
                                <?php echo $item['is_available'] ? 'Available' : 'Hidden'; ?>
                            </span>
                        </div>
                        
                        <div class="food-card-description">
                            <?php echo htmlspecialchars(substr($item['description'], 0, 100)); ?>
                            <?php if (strlen($item['description']) > 100) echo '...'; ?>
                        </div>
                        
                        <div class="food-card-price">
                            $<?php echo number_format($item['price'], 2); ?>
                        </div>
                        
                        <div class="food-card-actions">
                            <button class="btn btn-sm btn-outline-warning" onclick="editFood(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteFood(<?php echo $item['id']; ?>, '<?php echo addslashes($item['name']); ?>')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="toggleFood(<?php echo $item['id']; ?>)">
                                <i class="fas <?php echo $item['is_available'] ? 'fa-eye-slash' : 'fa-eye'; ?>"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Add Food Modal -->
<div class="modal fade" id="addFoodModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle text-warning"></i> Add New Food Item</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label class="form-label">Food Name *</label>
                        <input type="text" class="form-control" name="name" required placeholder="e.g., Margherita Pizza">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description / Ingredients *</label>
                        <textarea class="form-control" name="description" rows="3" required 
                            placeholder="Example: Fresh tomatoes, mozzarella cheese, basil, olive oil..."></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Price *</label>
                        <input type="number" step="0.01" class="form-control" name="price" required placeholder="0.00">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Food Image</label>
                        <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/jpg,image/gif" id="addImageInput">
                        <small class="text-muted">Recommended: JPG or PNG, max 2MB</small>
                        <div id="addImagePreview" class="image-preview" style="display: none;">
                            <img id="addPreviewImg" src="#" style="max-width: 150px; border-radius: 10px;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Add Food Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Food Modal -->
<div class="modal fade" id="editFoodModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit text-warning"></i> Edit Food Item</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Food Name *</label>
                        <input type="text" class="form-control" name="name" id="edit_name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description / Ingredients *</label>
                        <textarea class="form-control" name="description" id="edit_description" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Price *</label>
                        <input type="number" step="0.01" class="form-control" name="price" id="edit_price" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Change Image (optional)</label>
                        <input type="file" class="form-control" name="image" accept="image/*" id="editImageInput">
                        <div id="current_image_preview" class="image-preview"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Update Food Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Image preview for add modal
document.getElementById('addImageInput')?.addEventListener('change', function(e) {
    const preview = document.getElementById('addImagePreview');
    const previewImg = document.getElementById('addPreviewImg');
    
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(e.target.files[0]);
    } else {
        preview.style.display = 'none';
    }
});

function editFood(item) {
    document.getElementById('edit_id').value = item.id;
    document.getElementById('edit_name').value = item.name;
    document.getElementById('edit_description').value = item.description;
    document.getElementById('edit_price').value = item.price;
    
    const previewDiv = document.getElementById('current_image_preview');
    if (item.image) {
        previewDiv.innerHTML = `
            <small>Current image:</small><br>
            <img src="../../backend/uploads/${item.image}" class="current-image" alt="Current image">
            <br><small class="text-muted">Leave empty to keep current image</small>
        `;
    } else {
        previewDiv.innerHTML = '<small class="text-muted">No current image</small>';
    }
    
    new bootstrap.Modal(document.getElementById('editFoodModal')).show();
}

function deleteFood(id, name) {
    if (confirm(`Delete "${name}"? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function toggleFood(id) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="action" value="toggle">
        <input type="hidden" name="id" value="${id}">
    `;
    document.body.appendChild(form);
    form.submit();
}
</script>

<?php include_once '../components/footer.php'; ?>