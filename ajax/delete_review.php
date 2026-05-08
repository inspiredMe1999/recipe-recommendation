<?php
include '../includes/autoload.php';
header('Content-Type: application/json');

$review_id = $_POST['id'] ?? 0;
$response = ['success' => false, 'message' => 'Something went wrong'];

if (!$review_id) {
  echo json_encode($response);
  exit;
}

// Delete review
if (mysqli_query($conn, "DELETE FROM reviews WHERE review_id = $review_id")) {
  $response = ['success' => true, 'message' => 'Review deleted successfully.'];
}

echo json_encode($response);
exit;