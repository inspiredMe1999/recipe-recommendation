<?php

include "../includes/autoload.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["category_id"])) {
   
        // Sanitize and retrieve POST data
        $id = encryptor('decrypt', $_POST['id']);
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
        // Fetch the current image from the database
        $query = "SELECT * FROM categories WHERE category_id = $id";
        $result = mysqli_query($conn, $query);
    
        if (!$result || mysqli_num_rows($result) == 0) {
            echo "Error: category not found or deleted.";
            exit;
        }
    
        $row = mysqli_fetch_assoc($result);
    
        // Update the product in the database
        $update_query = "UPDATE categories SET name = '$category_name', description = '$description' WHERE category_id = $id";
        $update_result = mysqli_query($conn, $update_query);
    
        if ($update_result) {
            echo "Category updated successfully!";
        } else {
            echo "Error updating Category: " . mysqli_error($conn);
        }
    
        // mysqli_close($connection);
    }