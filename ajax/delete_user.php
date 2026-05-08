<?php
require '../includes/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['user_id'] ?? 0);

    if (!$user_id) {
        echo json_encode(["status" => "error", "message" => "Invalid user ID."]);
        exit;
    }

    // Delete from DB
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(["status" => "success", "message" => "user deleted successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete user."]);
    }
} /*else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
}*/