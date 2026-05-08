<?php
    include "header.php";

    if (isset($_GET['category_id'])) {
        $category_id = encryptor("decrypt", $_GET['category_id']);
        
        // Ensure product_id is an integer to avoid SQL injection
    
        // Fetch product details
    $query = "SELECT * FROM categories WHERE category_id = $category_id";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $category = mysqli_fetch_assoc($result); // Fetch the category details as an associative array
    } else {
        echo "Category not found!";
        exit;
    }

    }
?>
<main>
<div class="page-header">
    <h1>Edit Category</h1>
    <small>Home <i class="las la-angle-right"></i> <a href="categories.php">Categories</a> <i class="las la-angle-right"></i> <a href="edit_category.php">Edit category</a></small>
    <!-- <a href="add-product.php"><i class="las la-plus"></i> Add Product</a> -->
</div>

<div class="page-content">
<?php if (!empty($category)){ ?>
    <form action="" id="editCategoryForm" class="myform" method="post" style="background:#fff;padding:1rem">
    <input type="hidden" name="id" value="<?php echo encryptor("encrypt", $category['category_id']); ?>">

        <div class="input">
            <label for="">Category Name</label>
            <div>
                <input type="text" name="category_name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
            </div>
        </div>

        <div class="input">
            <label for="">Description</label>
            <div>
                    
                    <textarea name="description" id="" cols="30" rows="10" required><?php echo htmlspecialchars($category['description']); ?></textarea>
                </div>
            </div>
        <button type="submit" class="save">Update</button>
    </form>
    <?php } ?>
</div>
</main>

<script>
$(document).ready(function () {
//     const checkbox = document.getElementById('checkbox');

// checkbox.addEventListener('change', () => {
//     const isChecked = checkbox.checked ? 1 : 0;

    $('#editCategoryForm').on('submit', function (event) {
        event.preventDefault();
        
        let formData = new FormData(this);
        formData.append("category_id", true);

        $.ajax({
            url: '../ajax/edit_category.php',
            type: 'POST',
            data: formData,
            contentType: false, // Important for file upload
            processData: false, // Important for file upload
            success: function (response) {
                if (response.includes("Category updated successfully")) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Category updated successfully!',
                    });
                    $('#editCategoryForm')[0].reset(); // Reset form fields
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response, // Show the PHP error message
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An unexpected error occurred. Please try again.',
                });
            },
        });
    });
});
</script>


<?php 
    include "footer.php";
?> 