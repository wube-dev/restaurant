<?php
// ============================================================
// Database Configuration - Direct connection (No .env needed)
// ============================================================

// For LOCAL development
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'restaurant_db';

// FOR ONLINE DEPLOYMENT - Change these to your InfinityFree credentials
// $db_host = 'sqlXXX.infinityfree.com';     // Your host
// $db_user = 'epiz_XXXXXXXX';               // Your username
// $db_pass = 'your_password';               // Your password
// $db_name = 'epiz_XXXXXXXX_restaurant_db'; // Your database name

// Define constants
define('DB_HOST', $db_host);
define('DB_USERNAME', $db_user);
define('DB_PASSWORD', $db_pass);
define('DB_NAME', $db_name);

// Create database connection
$conn = mysqli_connect(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");

// Database class for OOP usage
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        $this->host = DB_HOST;
        $this->username = DB_USERNAME;
        $this->password = DB_PASSWORD;
        $this->db_name = DB_NAME;
    }

    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
            return null;
        }
        
        return $this->conn;
    }
}
?>