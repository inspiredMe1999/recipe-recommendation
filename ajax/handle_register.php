<?php
require '../includes/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $response = ['status' => 'error', 'message' => 'Email already exists'];
    } else {
        $query = "INSERT INTO users (full_name, email, password) VALUES ('$name', '$email', '$hashed_password')";
        if (mysqli_query($conn, $query)) {
            $response = ['status' => 'success', 'message' => 'Registration successful!'];
        } else {
            $response = ['status' => 'error', 'message' => 'Registration failed'];
        }
    }

    echo json_encode($response);
    exit;
}
?>