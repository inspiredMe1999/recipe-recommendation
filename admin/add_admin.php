<?php
// add_admin.php
require '../includes/config.php'; // Adjust the path to your DB connection file

// Set admin details manually here:
$username = 'adminuser123';
$email = 'admin@example.com';
$password = 'admin_123';

// Check inputs are not empty
if (empty($username) || empty($email) || empty($password)) {
    die("Please set username, email, and password in the script before running.");
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Prepare and execute insert
$stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed_password);

if ($stmt->execute()) {
    echo "Admin user '$username' added successfully.";
} else {
    echo "Error adding admin user: " . $stmt->error;
}

$stmt->close();
$conn->close();