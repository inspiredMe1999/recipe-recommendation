<?php
    include "header.php"
?>
<main>
<div class="page-header">
    <h1>Categories</h1>
    <small>Home <i class="las la-angle-right"></i> Categories <i class="las la-angle-right"></i> Add category</small>
    <!-- <a href="add-product.php"><i class="las la-plus"></i> Add Product</a> -->
</div>

<div class="page-content">
    <form action="" id="addCategoryForm" method="post" class="myform" style="background:#fff;padding:1rem">
        <div class="input">
            <label for="">Category Name</label>
            <div>

            <input type="text" name="category_name" placeholder="category..." required>
            </div>
        </div>
        <div class="input">
            <label for="">Description</label>
            <div>

                <textarea name="description" placeholder="Description..." id="" cols="30" rows="10" required></textarea>
            </div>
        </div>
        <button type="submit" class="save">Save</button>
    </form>
</div>
</main>

<script>
$(document).ready(function () {
    $('#addCategoryForm').on('submit', function (event) {
        event.preventDefault();

        let formData = new FormData(this);
        formData.append("add_category", true);

        $.ajax({
            url: '../ajax/add_category.php',
            type: 'POST',
            data: formData,
            contentType: false, // Important for file upload
            processData: false, // Important for file upload
            success: function (response) {
                if (response.includes("Category added successfully")) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Category added successfully!',
                    });
                    $('#addCategoryForm')[0].reset(); // Reset form fields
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