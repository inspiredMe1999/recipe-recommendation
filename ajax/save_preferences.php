<?php
include "../includes/autoload.php";

header('Content-Type: application/json'); // Important for JSON output


// Ensure user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location:../index.php");
    exit;
}

// Clear existing preferences
mysqli_query($conn, "DELETE FROM user_preferences WHERE user_id = $user_id");

function save_pref($conn, $user_id, $type, $value) {
    $value = strtolower(trim($value));
    if ($value !== '') {
        $stmt = mysqli_prepare($conn, "INSERT INTO user_preferences (user_id, preference_type, preference_value) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iss", $user_id, $type, $value);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

// Ingredients
if (!empty($_POST['ingredients'])) {
    $ingredients = explode(',', $_POST['ingredients']);
    foreach ($ingredients as $ingredient) {
        save_pref($conn, $user_id, 'ingredient', $ingredient);
    }
}

// Cuisine
if (!empty($_POST['cuisine'])) {
    save_pref($conn, $user_id, 'cuisine', $_POST['cuisine']);
}

// Diet
if (!empty($_POST['diet'])) {
    save_pref($conn, $user_id, 'diet', $_POST['diet']);
}

// Allergies
if (!empty($_POST['allergies'])) {
    $allergies = explode(',', $_POST['allergies']);
    foreach ($allergies as $allergy) {
        save_pref($conn, $user_id, 'allergy', $allergy);
    }
}

// Final JSON response
echo json_encode(['status' => 'success', 'message' => 'Preferences saved successfully']);
?>