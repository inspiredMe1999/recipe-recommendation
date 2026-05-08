<?php
include "../includes/autoload.php";

if (isset($_POST['category_id'])) {
    $category_id = encryptor('decrypt', $_POST['category_id']); // Decrypt the ID

    // Debugging: Check if the decrypted ID is correct
    if (!$category_id) {
        die("Invalid category ID.");
    }

    // Update the product to set deleted = 1 instead of deleting
    $query = "DELETE FROM categories WHERE category_id = '$category_id'";
    
    if (mysqli_query($conn, $query)) {
        echo "success";
    } else {
        echo "Error: " . mysqli_error($conn); // Show MySQL error
    }
}
?>
