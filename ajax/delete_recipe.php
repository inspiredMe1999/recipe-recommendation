<?php
include '../includes/autoload.php';
header('Content-Type: application/json');

$recipe_id = $_POST['id'] ?? 0;
$response = ['success' => false, 'message' => 'Something went wrong'];

if (!$recipe_id) {
  echo json_encode($response);
  exit;
}

// Delete image file
$img = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image_path FROM recipes WHERE recipe_id = $recipe_id"));
if ($img && file_exists("../uploads/".$img['image_path'])) {
  unlink("../uploads/".$img['image_path']);
}

// Delete related records
mysqli_query($conn, "DELETE FROM nutrition_facts WHERE recipe_id = $recipe_id");
mysqli_query($conn, "DELETE FROM recipe_ingredients WHERE recipe_id = $recipe_id");
mysqli_query($conn, "DELETE FROM reviews WHERE recipe_id = $recipe_id");
mysqli_query($conn, "DELETE FROM user_favorites WHERE recipe_id = $recipe_id");

// Delete recipe
if (mysqli_query($conn, "DELETE FROM recipes WHERE recipe_id = $recipe_id")) {
  $response = ['success' => true, 'message' => 'Recipe deleted successfully.'];
}

echo json_encode($response);
exit;