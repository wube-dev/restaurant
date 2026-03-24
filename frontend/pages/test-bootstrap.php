<?php
$page_title = "Test Bootstrap";
include_once '../components/header.php';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="alert alert-success">
                ✅ Bootstrap is working! If you see this styled alert, Bootstrap loaded correctly.
            </div>
        </div>
    </div>
    
    <!-- Test Grid System -->
    <div class="row g-4 mt-3">
        <div class="col-md-4">
            <div class="card bg-primary text-white p-3">
                Column 1 - Should be 33% width
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white p-3">
                Column 2 - Should be 33% width
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white p-3">
                Column 3 - Should be 33% width
            </div>
        </div>
    </div>
</div>

<?php include_once '../components/footer.php'; ?>