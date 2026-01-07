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
$username   = "root";      // update if different
$password   = "";          // update if you set a MySQL password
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

if (!isset($data['email'], $data['password'])) {
    sendError("Email and password required", 400);
}

$email = $conn->real_escape_string($data['email']);
$password = $data['password'];

// Fetch user
$sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // Verify password
    if (password_verify($password, $user['password'])) {
        echo json_encode([
            "success" => true,
            "message" => "Login successful",
            "user" => [
                "id" => $user['id'],
                "full_name" => $user['full_name'],
                "email" => $user['email']
            ]
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Invalid password"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "User not found"]);
}

$conn->close();
?>

