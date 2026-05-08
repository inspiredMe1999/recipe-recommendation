<?php
include "../includes/autoload.php";

// Sanitize and retrieve POST data
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Insert query
    $sql = mysqli_query($conn, "INSERT INTO categories (name, description)
            VALUES('$category_name', '$description')");
    
    if ($sql) {
        echo "Category added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }