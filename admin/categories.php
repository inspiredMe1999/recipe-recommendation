<?php
    include "header.php"
?>
<style>
/* Dark overlay */
#dark-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0, 0, 0, 0.5);
  z-index: 10000000;
}

/* Modal styles */
.modal {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background: white;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
  padding: 20px;
  border-radius: 10px;
  z-index: 100000000;
  width: min(40rem, 90%);
  //text-align: center;
  max-height: 80vh;
  overflow: auto;
}

.modal-content h2 {
  margin: 0;
  margin-bottom: 10px;
}
.modal .input, .modal .input div, input {
    width:100%;
}
.modal .input div > input[type="text"] {
    width:100%;
}
.modal-content p {
  margin-bottom: 10px;
}
.myform {
    background: #fff;
}

#close-btn {
  background-color: var(--main-color);
  /* background-color: yellow; */
}
.actions a {
      padding: 5px 10px;
      border-radius: 12px;
      font-size:1rem;
      color: #fff;
    }
    .actions .view {
        background: orange;
    }
    .actions .delete {
        background: red;
    }
    .actions .edit {
        background:blue;
    }
</style>
<main>
<div class="page-header">
    <h1>Categories</h1>
    <small>Home <i class="las la-angle-right"></i> Category</small>
</div>

<div class="page-content">
    <div class="records table-responsive">

    <div class="record-header">
        <div class="add">
            <!-- <span>Entries</span>
            <select name="" id="">
                <option value="">ID</option>
            </select> -->
            <a href="add_category.php"><button><i class="las la-plus"></i> Add Category</button></a>
        </div>
    </div>


  <!-- Modal -->
  <div id="modal-box" class="modal hidden">
    <div class="modal-content">
      <h2>Category Details</h2>
      <!-- <p>Here you can edit your details.</p> -->
        <div class="input">
            <label for="">Category Name</label>
            <div>

            <input type="text" id="category-name" readonly>
            </div>
        </div>
        <div class="input">
            <label for="">Description</label>
            <div>
            <textarea id="description" readonly></textarea>
            </div>
        </div>
      <button id="close-btn" class="btn">Close</button>
    </div>
  </div>
  
   <div id="dark-overlay" class="hidden"></div>
   
    <div id="categories">
    <table width="100%">
        <thead>
            <tr>
                <th>#</th>
                <th><span class="las la-sort"></span> CATEGORY</th>
                <th><span class="las la-sort"></span> DESCRIPTION</th>
                <th><span class="las la-sort"></span> ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $sql = "SELECT * FROM categories";
                $result = mysqli_query($conn, $sql);
                
                $num = 0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $num++;
            ?>
            <tr>
                <td><?= $num; ?></td>
                <td>
                    <div class="client">
                        <div class="client-info">
                            <h4><?= $row['name']; ?></h4>
                            <!-- <small>bruno@crossover.org</small> -->
                        </div>
                    </div>
                </td>
                <td>
                <?= $row['description']; ?>
                </td>
                <td>
                    <div class="actions">
                    <a href="edit_category.php?category_id=<?= encryptor('encrypt', $row['category_id']); ?>" class="edit"><span class="las la-edit"></span> Edit</a>
                        <a href="javascript:void(0)" class="view view-btn" data-id="<?= encryptor('encrypt', $row['category_id']); ?>"><span class="las la-eye"></span> View</a>
                        <a href="javascript:void(0)" class="delete delete-btn" data-id="<?= encryptor('encrypt', $row['category_id']); ?>"><span class="las la-trash"></span> Delete</a>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</div>
</div>
</main>

<script>

$(document).ready(function () {

    // Event delegation for dynamically added view buttons
    $("#categories").on("click", ".view-btn", function () {
        let categoryId = $(this).data("id");

        $.ajax({
            url: "../ajax/get_category.php",
            type: "GET",
            data: { id: categoryId },
            dataType: "json",
            success: function (data) {
                $("#category-name").val(data.name);
                $("#description").val(data.description);

                $("#modal-box").removeClass("hidden");
                $("#dark-overlay").removeClass("hidden");
            },
            error: function () {
                alert("Error fetching category details.");
            }
        });
    });

    // Close modal functionality
    function closeModal() {
        $("#modal-box").addClass("hidden");
        $("#dark-overlay").addClass("hidden");
    }

    // Attach close modal event
    $("#close-btn").on("click", closeModal);
    $("#dark-overlay").on("click", closeModal);

    // Event delegation for dynamically added delete buttons
    $("#categories").on("click", ".delete-btn", function () {
        let categoryId = $(this).data("id");
        let row = $(this).closest("tr");

        Swal.fire({
            title: "Are you sure?",
            text: "This will delete the category!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "../ajax/delete_category.php",
                    type: "POST",
                    data: { category_id: categoryId },
                    success: function (response) {
                        if (response.trim() === "success") {
                            Swal.fire("Deleted!", "Category has been removed.", "success");
                            row.fadeOut(500, function () { $(this).remove(); });
                        } else {
                            Swal.fire("Error!", response, "error");
                        }
                    }
                });
            }
        });
    });
});


</script>
<?php 
    include "footer.php";
?>    