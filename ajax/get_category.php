<?php
include "../includes/autoload.php";

// Get product ID from the request
$category_id = encryptor("decrypt", $_GET['id']);

// Query the product details
$sql = "SELECT * FROM categories WHERE category_id = $category_id";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $category = $result->fetch_assoc();
    echo json_encode($category); // Return product details as JSON
} else {
    echo json_encode(['error' => 'Product not found']);
}

$conn->close();
?>