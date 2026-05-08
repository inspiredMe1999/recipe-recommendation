<?php
include '../includes/autoload.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];
$recipe_id = $_POST['recipe_id'] ?? 0;

// Get and sanitize input
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$instructions = trim($_POST['instructions'] ?? '');
$category_id = $_POST['category_id'] ?? '';
$diet_type = trim($_POST['diet_type'] ?? '');
$cuisine = trim($_POST['cuisine'] ?? '');
$prep_time = $_POST['prep_time'] ?? '';
$cooking_time = $_POST['cooking_time'] ?? '';
$servings = $_POST['servings'] ?? '';
$acommpaniments = $_POST['accompaniments'] ?? '';
$calories = $_POST['calories'] ?? '';
$protein = $_POST['protein'] ?? '';
$carbs = $_POST['carbohydrates'] ?? '';
$fat = $_POST['fat'] ?? '';
$ingredients = $_POST['ingredients'] ?? [];
$quantities = $_POST['quantities'] ?? [];

$image_path = $_POST['old_image']; // default: keep old image

if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
  $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
  $filename = 'recipe_' . time() . '.' . $ext;
  $target = $filename;

  if (move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $target)) {
        if (!empty($image_path) && file_exists('../uploads/' . $image_path)) {
                unlink('../uploads/' . $image_path); // Delete the old image
          }
        $image_path = $target;
  }
}


// validate all required fields
if (
  $name === '' || $description === '' || $instructions === '' ||
  empty($category_id) || $diet_type === '' || $cuisine === '' ||
  $prep_time === '' || $cooking_time === '' || $servings === '' ||
  $calories === '' || $protein === '' || $carbs === '' || $fat === '' ||
  empty($ingredients)
) {
  $response['message'] = "Please fill in all required fields including ingredients.";
  echo json_encode($response);
  exit;
}

// Update main recipe
$sql = "UPDATE recipes SET name=?, description=?, instructions=?, category_id=?, diet_type=?, cuisine=?, prep_time=?, cooking_time=?, servings=?, accompaniments=?, image_path=? WHERE recipe_id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssssssssssi", $name, $description, $instructions, $category_id, $diet_type, $cuisine, $prep_time, $cooking_time, $servings, $acommpaniments, $image_path, $recipe_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Update nutrition
$sql = "UPDATE nutrition_facts SET calories=?, protein=?, carbohydrates=?, fat=? WHERE recipe_id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ddddi", $calories, $protein, $carbs, $fat, $recipe_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Rebuild ingredients
mysqli_query($conn, "DELETE FROM recipe_ingredients WHERE recipe_id = $recipe_id");

foreach ($ingredients as $name) {
  $originalName = trim($name); // e.g. 'Palm Oil'
  $qty = isset($quantities[$originalName]) ? trim($quantities[$originalName]) : '';

  if ($qty === '') continue; // Skip if quantity is blank

  $lowerName = strtolower($originalName);

  // Check if ingredient exists
  $stmt = mysqli_prepare($conn, "SELECT ingredient_id FROM ingredients WHERE LOWER(name) = LOWER(?)");
  mysqli_stmt_bind_param($stmt, "s", $lowerName);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $row = mysqli_fetch_assoc($result);
  mysqli_stmt_close($stmt);

  if ($row) {
    $ingredient_id = $row['ingredient_id'];
  } else {
    // Insert new ingredient
    $stmt = mysqli_prepare($conn, "INSERT INTO ingredients (name) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $originalName);
    mysqli_stmt_execute($stmt);
    $ingredient_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
  }

  // Insert into recipe_ingredients
  $stmt = mysqli_prepare($conn, "INSERT INTO recipe_ingredients (recipe_id, ingredient_id, quantity) VALUES (?, ?, ?)");
  mysqli_stmt_bind_param($stmt, "iis", $recipe_id, $ingredient_id, $qty);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
}

$response['success'] = true;
$response['message'] = "Recipe updated successfully!";
echo json_encode($response);
exit;