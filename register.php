<?php
// Enable error reporting for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors, but log them

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Function to send JSON error response
function sendError($message, $code = 500) {
    http_response_code($code);
    echo json_encode(["success" => false, "message" => $message]);
    exit;
}

$servername = "localhost";
$username   = "root";      // change if you use another MySQL user
$password   = "";          // change if you have a MySQL password
$dbname     = "snsudb";

// Connect without db to create it if needed
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    sendError("Database connection failed: " . $conn->connect_error, 500);
}

// Create database if not exists
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql_create_db) !== TRUE) {
    sendError("Database creation failed: " . $conn->error, 500);
}

// Select the database
$conn->select_db($dbname);

// Create table if not exists
$sql_create = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_create) !== TRUE) {
    sendError("Table creation failed: " . $conn->error, 500);
}

// Get and parse JSON input
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Check if JSON decoding failed
if (json_last_error() !== JSON_ERROR_NONE) {
    sendError("Invalid JSON data received", 400);
}

if (!isset($data['full_name'], $data['email'], $data['password'])) {
    sendError("Missing required fields", 400);
}

// Validate email format
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    sendError("Invalid email format", 400);
}

// Validate password length
if (strlen($data['password']) < 6) {
    sendError("Password must be at least 6 characters long", 400);
}

$full_name = $conn->real_escape_string($data['full_name']);
$email     = $conn->real_escape_string($data['email']);
$password  = password_hash($data['password'], PASSWORD_BCRYPT); // ✅ secure

// Check if email already exists
$check_sql = "SELECT id FROM users WHERE email = '$email' LIMIT 1";
$check_result = $conn->query($check_sql);
if (!$check_result) {
    sendError("Database query failed: " . $conn->error, 500);
}
if ($check_result->num_rows > 0) {
    sendError("Email already registered. Please use a different email or log in.", 409);
}

$sql = "INSERT INTO users (full_name, email, password) VALUES ('$full_name', '$email', '$password')";

if ($conn->query($sql) === TRUE) {
    http_response_code(200);
    echo json_encode(["success" => true, "message" => "Registration successful"]);
} else {
    http_response_code(500);
    // Check for duplicate entry error
    if (strpos($conn->error, 'Duplicate entry') !== false) {
        echo json_encode(["success" => false, "message" => "Email already registered. Please use a different email or log in."]);
    } else {
        echo json_encode(["success" => false, "message" => "Registration failed: " . $conn->error]);
    }
}

$conn->close();
?>

