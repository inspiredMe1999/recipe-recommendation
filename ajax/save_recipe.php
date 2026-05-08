<?php
include '../includes/autoload.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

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

// validate all selected ingredients have a quantity
foreach ($ingredients as $i) {
  $i = strtolower(trim($i));
  if (!isset($quantities[$i]) || trim($quantities[$i]) === '') {
    $response['message'] = "Please provide a quantity for ingredient: $i.";
    echo json_encode($response);
    exit;
  }
}


// Upload image
$image_path = '';
if ($_FILES['image']['tmp_name']) {
  $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

  $image_path = 'recipe_' . time() . '.' . $ext;
  $dir = '../uploads/' . $image_path;
  move_uploaded_file($_FILES['image']['tmp_name'], $dir);
}

// Insert into recipes table
$sql = "INSERT INTO recipes (category_id, name, description, instructions, diet_type, cuisine, prep_time, cooking_time, servings, accompaniments, image_path)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "issssssssss", $category_id, $name, $description, $instructions, $diet_type, $cuisine, $prep_time, $cooking_time, $servings, $acommpaniments, $image_path);
mysqli_stmt_execute($stmt);
$recipe_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);


    // Insert into nutrition_facts
$sql = "INSERT INTO nutrition_facts (recipe_id, calories, protein, carbohydrates, fat)
        VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "idddd", $recipe_id, $calories, $protein, $carbs, $fat);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);


// Insert ingredients and link with recipe
foreach ($ingredients as $ingredient) {
  $ingredient = strtolower(trim($ingredient));
  $qty = $quantities[$ingredient] ?? '';

  // Check if ingredient exists
  $stmt = mysqli_prepare($conn, "SELECT ingredient_id FROM ingredients WHERE LOWER(name) = LOWER(?)");
  mysqli_stmt_bind_param($stmt, "s", $ingredient);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $row = mysqli_fetch_assoc($result);
  mysqli_stmt_close($stmt);

  if ($row) {
    $ingredient_id = $row['ingredient_id'];
  } else {
    $stmt = mysqli_prepare($conn, "INSERT INTO ingredients (name) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $ingredient);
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
$response['message'] = "Recipe added successfully!";

echo json_encode($response);
exit;

?>