<?php
require '../includes/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);

    $query = "SELECT * FROM users
              WHERE user_id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        echo json_encode([
            "status" => "success",
            "tenant" => $user
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "user not found."
        ]);
    }
}