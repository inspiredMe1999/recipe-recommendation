<?php
ob_start();
include "../includes/autoload.php";
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'not_logged_in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$recipe_id = $_POST['recipe_id'] ?? 0;

if (!$recipe_id || !is_numeric($recipe_id)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid recipe ID']);
    exit;
}

// Check if already favorited
$sql_check = "SELECT 1 FROM user_favorites WHERE user_id = ? AND recipe_id = ?";
$stmt = mysqli_prepare($conn, $sql_check);
mysqli_stmt_bind_param($stmt, "ii", $user_id, $recipe_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    // Delete favorite (unfavorite)
    $sql_delete = "DELETE FROM user_favorites WHERE user_id = ? AND recipe_id = ?";
    $stmt_del = mysqli_prepare($conn, $sql_delete);
    mysqli_stmt_bind_param($stmt_del, "ii", $user_id, $recipe_id);
    mysqli_stmt_execute($stmt_del);

    echo json_encode(['status' => 'success', 'favorited' => false]);
} else {
    // Insert favorite
    $sql_insert = "INSERT INTO user_favorites (user_id, recipe_id) VALUES (?, ?)";
    $stmt_ins = mysqli_prepare($conn, $sql_insert);
    mysqli_stmt_bind_param($stmt_ins, "ii", $user_id, $recipe_id);
    mysqli_stmt_execute($stmt_ins);

    echo json_encode(['status' => 'success', 'favorited' => true]);
}
?>