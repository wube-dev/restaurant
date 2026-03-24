<?php
// Debug upload directory
$uploadDir = __DIR__ . '/uploads/';

echo "<h1>Image Upload Debug</h1>";

// Check if directory exists
echo "<h2>1. Check Upload Directory:</h2>";
if (file_exists($uploadDir)) {
    echo "<p style='color:green'>✓ Upload directory exists: $uploadDir</p>";
    
    // Check permissions
    if (is_writable($uploadDir)) {
        echo "<p style='color:green'>✓ Directory is writable</p>";
    } else {
        echo "<p style='color:red'>✗ Directory is NOT writable!</p>";
    }
} else {
    echo "<p style='color:red'>✗ Upload directory does NOT exist!</p>";
    echo "<p>Creating directory...</p>";
    mkdir($uploadDir, 0777, true);
    echo "<p style='color:green'>✓ Directory created</p>";
}

// List uploaded images
echo "<h2>2. Uploaded Images:</h2>";
$files = scandir($uploadDir);
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        $filePath = $uploadDir . $file;
        echo "<div>";
        echo "<img src='/restaurant/backend/uploads/$file' style='width:100px; height:100px; object-fit:cover; margin:5px;'>";
        echo "<br><small>$file</small>";
        echo "</div>";
    }
}

// Check database
echo "<h2>3. Database Food Items:</h2>";
$conn = mysqli_connect('localhost', 'root', '', 'restaurant_db');
$result = mysqli_query($conn, "SELECT id, name, image FROM food_items");
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>ID</th><th>Name</th><th>Image Filename</th><th>File Exists?</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . ($row['image'] ? $row['image'] : 'NULL') . "</td>";
    echo "<td>";
    if ($row['image']) {
        $filePath = $uploadDir . $row['image'];
        if (file_exists($filePath)) {
            echo "<span style='color:green'>✓ Exists</span>";
            echo "<br><img src='/restaurant/backend/uploads/" . $row['image'] . "' style='width:50px;'>";
        } else {
            echo "<span style='color:red'>✗ Missing</span>";
        }
    } else {
        echo "<span style='color:orange'>No image</span>";
    }
    echo "</td>";
    echo "</tr>";
}
echo "</table>";
?>