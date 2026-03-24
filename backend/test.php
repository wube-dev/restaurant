<?php
// ============================================================
// TEST PAGE - visit http://localhost/restaurant/backend/test.php
// This page checks every part of the system step by step.
// DELETE this file before submitting the project.
// ============================================================

// Load .env configuration
$env_file = __DIR__ . '/../.env';
if (file_exists($env_file)) {
    $lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        $parts = explode('=', $line, 2);
        if (count($parts) == 2) {
            $key = trim($parts[0]);
            $value = trim($parts[1]);
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}

// Get database credentials from .env
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';
$db_name = getenv('DB_NAME') ?: 'restaurant_system';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>System Test - Restaurant System</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 720px; margin: 2rem auto; padding: 0 1rem; background: #f5f5f5; }
  h1   { color: #1F3864; }
  h2   { color: #2E5FA3; margin-top: 1.5rem; border-bottom: 2px solid #ddd; padding-bottom: .3rem; }
  .ok  { background:#e8f5e9; border-left:4px solid #2E7D32; padding:.5rem .8rem; border-radius:4px; margin:.4rem 0; }
  .err { background:#fdecea; border-left:4px solid #c62828; padding:.5rem .8rem; border-radius:4px; margin:.4rem 0; }
  .inf { background:#e3f2fd; border-left:4px solid #1565C0; padding:.5rem .8rem; border-radius:4px; margin:.4rem 0; }
  pre  { background:#f5f5f5; padding:.6rem; border-radius:4px; font-size:.85rem; overflow:auto; }
  a    { color:#2E5FA3; text-decoration: none; }
  a:hover { text-decoration: underline; }
  .summary { background: #fff; padding: 1rem; border-radius: 8px; margin-top: 1.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
</style>
</head>
<body>
<h1>🔧 Restaurant System — System Test</h1>
<p>Checking every part of the system step by step.</p>

<?php

$tests_passed = 0;
$tests_failed = 0;

// ── TEST 1: PHP is running ──────────────────────────────────
echo "<h2>Test 1: PHP Environment</h2>";
echo "<div class='ok'>✅ PHP " . PHP_VERSION . " is running correctly.</div>";
$tests_passed++;

// ── TEST 2: .env file exists ────────────────────────────────
echo "<h2>Test 2: Environment Configuration (.env)</h2>";
if (file_exists(__DIR__ . '/../.env')) {
    echo "<div class='ok'>✅ .env file found in restaurant folder.</div>";
    echo "<div class='inf'>📌 Database: " . $db_name . " | Host: " . $db_host . " | User: " . $db_user . "</div>";
    $tests_passed++;
} else {
    echo "<div class='err'>❌ .env file NOT found at: " . __DIR__ . '/../.env' . "</div>";
    echo "<div class='inf'>👉 Create .env file with database credentials.</div>";
    $tests_failed++;
}

// ── TEST 3: File paths are correct ─────────────────────────
echo "<h2>Test 3: Required Files</h2>";
$files_to_check = [
    __DIR__ . "/config/database.php",
    __DIR__ . "/models/User.php",
    __DIR__ . "/api/register.php",
    __DIR__ . "/../frontend/components/header.php",
    __DIR__ . "/../frontend/components/footer.php",
    __DIR__ . "/../frontend/pages/register.php",
];

$all_files_ok = true;
foreach ($files_to_check as $f) {
    if (file_exists($f)) {
        echo "<div class='ok'>✅ Found: " . basename(dirname($f)) . "/" . basename($f) . "</div>";
        $tests_passed++;
    } else {
        echo "<div class='err'>❌ MISSING: " . $f . "</div>";
        $tests_failed++;
        $all_files_ok = false;
    }
}

// ── TEST 4: Database connection ─────────────────────────────
echo "<h2>Test 4: Database Connection</h2>";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if ($conn) {
    echo "<div class='ok'>✅ Connected to MySQL successfully.</div>";
    echo "<div class='ok'>✅ Database <strong>" . $db_name . "</strong> found.</div>";
    $tests_passed++;
} else {
    echo "<div class='err'>❌ Connection FAILED: " . mysqli_connect_error() . "</div>";
    echo "<div class='inf'>👉 Make sure MySQL is running in XAMPP Control Panel.</div>";
    echo "<div class='inf'>👉 Check database name in .env file is correct.</div>";
    $tests_failed++;
    $conn = null;
}

// ── TEST 5: Tables exist ────────────────────────────────────
echo "<h2>Test 5: Database Tables</h2>";

if ($conn) {
    $tables = ["users", "food_items", "orders", "order_items", "archived_orders", "archived_order_items", "monthly_reports"];
    $tables_found = 0;
    
    foreach ($tables as $table) {
        $res = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
        if (mysqli_num_rows($res) > 0) {
            echo "<div class='ok'>✅ Table <strong>$table</strong> exists.</div>";
            $tables_found++;
            $tests_passed++;
        } else {
            echo "<div class='err'>❌ Table <strong>$table</strong> is MISSING.</div>";
            $tests_failed++;
        }
    }
    
    if ($tables_found == 0) {
        echo "<div class='inf'>👉 Run initial.sql in phpMyAdmin to create tables.</div>";
    } elseif ($tables_found == count($tables)) {
        echo "<div class='ok'>🎉 All " . count($tables) . " tables are present!</div>";
    }
} else {
    echo "<div class='err'>❌ Skipped — no database connection.</div>";
    $tests_failed++;
}

// ── TEST 6: Seed data (users) ──────────────────────────────
echo "<h2>Test 6: User Accounts</h2>";

if ($conn) {
    $res = mysqli_query($conn, "SELECT id, name, email, role FROM users");
    if (mysqli_num_rows($res) > 0) {
        echo "<div class='ok'>✅ Found " . mysqli_num_rows($res) . " user(s) in database:</div>";
        while ($row = mysqli_fetch_assoc($res)) {
            $badge = $row["role"] == 'admin' ? '🛡️' : ($row["role"] == 'staff' ? '👨‍🍳' : '👤');
            echo "<div class='inf'>$badge <strong>" . $row["name"] . "</strong> — " . $row["email"] . " (<em>" . $row["role"] . "</em>)</div>";
        }
        $tests_passed++;
    } else {
        echo "<div class='err'>❌ No users found in the database.</div>";
        echo "<div class='inf'>👉 Run initial.sql to add admin and staff accounts.</div>";
        $tests_failed++;
    }
} else {
    echo "<div class='err'>❌ Skipped — no database connection.</div>";
    $tests_failed++;
}

// ── TEST 7: Food items ──────────────────────────────────────
echo "<h2>Test 7: Food Items</h2>";

// ── TEST 7: Food items ──────────────────────────────────────
echo "<h2>Test 7: Food Items</h2>";

if ($conn) {
    $res = mysqli_query($conn, "SELECT id, name, price, is_available FROM food_items");
    if ($res && mysqli_num_rows($res) > 0) {
        echo "<div class='ok'>✅ Found " . mysqli_num_rows($res) . " food item(s):</div>";
        $count = 0;
        while ($row = mysqli_fetch_assoc($res)) {
            $status = $row['is_available'] == 1 ? '✅ Available' : '❌ Hidden';
            echo "<div class='inf'>🍽️ <strong>" . htmlspecialchars($row["name"]) . "</strong> — $" . number_format($row["price"], 2) . " ($status)</div>";
            $count++;
            if ($count >= 5) break;
        }
        if (mysqli_num_rows($res) > 5) {
            echo "<div class='inf'>... and " . (mysqli_num_rows($res) - 5) . " more items.</div>";
        }
        $tests_passed++;
    } else {
        echo "<div class='err'>❌ No food items found in database.</div>";
        echo "<div class='inf'>👉 Run SQL to insert sample food items.</div>";
        $tests_failed++;
    }
} else {
    echo "<div class='err'>❌ Skipped — no database connection.</div>";
    $tests_failed++;
}

// ── TEST 8: PHP Sessions ─────────────────────────────────────
echo "<h2>Test 8: PHP Sessions</h2>";
$_SESSION["test_value"] = "hello_session_" . time();
if (isset($_SESSION["test_value"]) && $_SESSION["test_value"] !== "") {
    echo "<div class='ok'>✅ Sessions are working.</div>";
    echo "<div class='inf'>📌 Session ID: " . session_id() . "</div>";
    $tests_passed++;
} else {
    echo "<div class='err'>❌ Sessions are NOT working.</div>";
    $tests_failed++;
}
// ── TEST 9: Password hash test ──────────────────────────────
echo "<h2>Test 9: Password Hashing</h2>";
$plain    = "test123";
$hashed   = password_hash($plain, PASSWORD_DEFAULT);
$verified = password_verify($plain, $hashed);

if ($verified) {
    echo "<div class='ok'>✅ password_hash() and password_verify() are working.</div>";
    echo "<div class='inf'>🔐 Password 'test123' → hash: " . substr($hashed, 0, 35) . "...</div>";
    $tests_passed++;
} else {
    echo "<div class='err'>❌ Password functions not working.</div>";
    $tests_failed++;
}

// ── TEST 10: Logs folder test ───────────────────────────────
echo "<h2>Test 10: Logs Folder (Chapter 3)</h2>";
$log_path = __DIR__ . "/logs/";
if (!file_exists($log_path)) {
    mkdir($log_path, 0777, true);
    echo "<div class='inf'>📁 Logs folder created.</div>";
}

$log_file = $log_path . "order_log.txt";
$entry    = date("Y-m-d H:i:s") . " | System test completed successfully\n";

if (file_put_contents($log_file, $entry, FILE_APPEND)) {
    echo "<div class='ok'>✅ File write works. Log entry added to order_log.txt</div>";
    $tests_passed++;
} else {
    echo "<div class='err'>❌ Cannot write to logs/order_log.txt. Check folder permissions.</div>";
    $tests_failed++;
}

// ── TEST 11: Regex test ─────────────────────────────────────
echo "<h2>Test 11: Regular Expressions</h2>";
$test_email = "student@university.edu";
if (preg_match("/^[\w\-\.]+@([\w\-]+\.)+[\w\-]{2,4}$/", $test_email)) {
    echo "<div class='ok'>✅ Email validation regex works. '$test_email' is valid.</div>";
    $tests_passed++;
} else {
    echo "<div class='err'>❌ Email regex failed.</div>";
    $tests_failed++;
}

$test_phone = "0912345678";
if (preg_match("/^[0-9]{9,15}$/", $test_phone)) {
    echo "<div class='ok'>✅ Phone validation regex works. '$test_phone' passed.</div>";
    $tests_passed++;
} else {
    echo "<div class='err'>❌ Phone regex failed.</div>";
    $tests_failed++;
}

// ── SUMMARY ─────────────────────────────────────────────────
echo "<div class='summary'>";
echo "<h2>📊 Test Summary</h2>";
echo "<div class='ok' style='font-size:1.2rem;'>✅ Tests Passed: $tests_passed</div>";
if ($tests_failed > 0) {
    echo "<div class='err' style='font-size:1.2rem;'>❌ Tests Failed: $tests_failed</div>";
} else {
    echo "<div class='ok' style='font-size:1.2rem;'>🎉 ALL TESTS PASSED! System is ready!</div>";
}
echo "</div>";

// ── QUICK LINKS ─────────────────────────────────────────────
echo "<h2>🔗 Quick Links</h2>";
echo "<div class='inf'>👉 <a href='/restaurant/frontend/pages/index.php'>🏠 Home Page</a></div>";
echo "<div class='inf'>👉 <a href='/restaurant/frontend/pages/register.php'>📝 Register Page</a></div>";
echo "<div class='inf'>👉 <a href='/restaurant/frontend/pages/login.php'>🔐 Login Page</a></div>";
echo "<div class='inf'>👉 <a href='/restaurant/frontend/pages/menu.php'>🍽️ Menu Page</a></div>";

if ($conn) {
    // Check if admin exists
    $admin_check = mysqli_query($conn, "SELECT id FROM users WHERE role='admin' LIMIT 1");
    if (mysqli_num_rows($admin_check) > 0) {
        echo "<div class='inf'>👑 <a href='/restaurant/frontend/pages/admin-dashboard.php'>Admin Dashboard</a> (admin@restaurant.com / admin123)</div>";
    }
    
    $staff_check = mysqli_query($conn, "SELECT id FROM users WHERE role='staff' LIMIT 1");
    if (mysqli_num_rows($staff_check) > 0) {
        echo "<div class='inf'>👨‍🍳 <a href='/restaurant/frontend/pages/staff-dashboard.php'>Staff Dashboard</a> (staff@restaurant.com / staff123)</div>";
    }
    
    mysqli_close($conn);
}
?>

<p style="margin-top:2rem; color:#888; font-size:.85rem; text-align:center;">
  ⚠️ <strong>IMPORTANT:</strong> Delete <strong>backend/test.php</strong> before submitting your project.
</p>
</body>
</html>