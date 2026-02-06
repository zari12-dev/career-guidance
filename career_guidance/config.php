<?php
// config.php - Enhanced with security and better error handling
// REMOVED session_start() from here

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'career_guidance_system';

// Security: Hide errors from users in production
error_reporting(E_ALL);
ini_set('display_errors', 0); // Changed to 0 to hide errors from users
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

function handle_db_error($message) {
    error_log("Database Error: " . $message);
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION['error'] = "System temporarily unavailable. Please try again.";
    }
    header("Location: error.php");
    exit();
}

try {
    $conn = new mysqli($host, $username, $password);
    
    if ($conn->connect_error) {
        throw new Exception("MySQL connection failed: " . $conn->connect_error);
    }
    
    // Check if database exists
    $result = $conn->query("SHOW DATABASES LIKE '$database'");
    if ($result->num_rows == 0) {
        $conn->query("CREATE DATABASE $database");
    }
    
    $conn->select_db($database);
    $conn->set_charset("utf8mb4");
    
    // Check if users table exists and create admin if needed
    $table_check = $conn->query("SHOW TABLES LIKE 'users'");
    if ($table_check->num_rows == 0) {
        // You should import your SQL file here
        handle_db_error("Database tables not set up. Please import SQL file.");
    }
    
} catch (Exception $e) {
    handle_db_error($e->getMessage());
}

// Enhanced sanitization function
function sanitize_input($data) {
    global $conn;
    if (empty($data)) return '';
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return mysqli_real_escape_string($conn, $data);
}

// Password strength validation
function is_strong_password($password) {
    return strlen($password) >= 8 && 
           preg_match('/[A-Z]/', $password) &&
           preg_match('/[a-z]/', $password) &&
           preg_match('/[0-9]/', $password) &&
           preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password);
}

// Password hashing
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}
?>