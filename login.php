<?php
require_once 'config.php';

// Vulnerability 1: SQL Injection
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$conn = get_db();
$query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    echo "Welcome, $username!";
} else {
    echo "Invalid credentials, buddy";
}
