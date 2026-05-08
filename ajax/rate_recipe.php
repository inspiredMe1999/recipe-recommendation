<?php
include "../includes/autoload.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'You must be logged in to submit a review.'
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];
$recipe_id = $_POST['recipe_id'];
$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : null;
$comment = trim($_POST['comment']);
$date = date("Y-m-d H:i:s");

$response = ['status' => 'error', 'message' => 'Something went wrong.'];

// Check if review already exists
$sql = "SELECT * FROM reviews WHERE user_id = ? AND recipe_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $user_id, $recipe_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    // Update existing review
    $update = "UPDATE reviews SET rating = ?, comment = ?, updated_at = ? WHERE user_id = ? AND recipe_id = ?";
    $stmt = mysqli_prepare($conn, $update);
    mysqli_stmt_bind_param($stmt, "issii", $rating, $comment, $date, $user_id, $recipe_id);
    if (mysqli_stmt_execute($stmt)) {
        $response = ['status' => 'success', 'message' => 'Your review has been updated!'];
    }
} else {
    // Insert new review
    $insert = "INSERT INTO reviews (user_id, recipe_id, rating, comment, created_at) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert);
    mysqli_stmt_bind_param($stmt, "iiiss", $user_id, $recipe_id, $rating, $comment, $date);
    if (mysqli_stmt_execute($stmt)) {
        $response = ['status' => 'success', 'message' => 'Your review has been submitted!'];
    }
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
exit;