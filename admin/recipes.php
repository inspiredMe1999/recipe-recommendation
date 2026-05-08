<?php
    include "header.php";
    
    // Fetch all recipes with category names
$sql = "
  SELECT r.recipe_id, r.name, r.image_path, r.cuisine, r.diet_type, r.prep_time, r.cooking_time, r.servings,
         c.name AS category
  FROM recipes r
  LEFT JOIN categories c ON r.category_id = c.category_id
  ORDER BY r.recipe_id DESC
";
$result = mysqli_query($conn, $sql);

?>
<style>
    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.6);
    }

    .modal-content {
      background-color: #fff;
      margin: 20px auto;
      padding: 20px;
      border-radius: 10px;
      width: 90%;
      max-width: 500px;
      position: relative;
    }

    .close {
      color: #aaa;
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
    }

    .close:hover {
      color: #000;
    }

    .modal form input, .modal form textarea, select {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .modal form button {
      padding: 10px 15px;
      background-color: #007bff;
      border: none;
      color: white;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
    }

    .modal form button:hover {
      background-color: #0056b3;
    }
    .badge {
      padding: 5px 10px;
      border-radius: 12px;
      font-size: 0.85em;
      color: #fff;
    }

    .available { background-color: #ffc107; }
    .occupied { background-color: #28a745; }
    
    th, td {
        white-space:nowrap;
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
    <h1>Recipes</h1>
    <small>Home <i class="las la-angle-right"></i> <a href="recipes.php">Recipes</a></small>
    <!-- <a href="add-product.php"><i class="las la-plus"></i> Add Product</a> -->
</div>

<div class="page-content">
    <div class="records table-responsive">

    <div class="record-header">
        <div class="add">
            <!-- <span>Entries</span>
            <select name="" id="">
                <option value="">ID</option>
            </select> -->
            <a href="add_recipe.php"><button><i class="las la-plus"></i> Add Recipe</button></a>
        </div>

        <!--<div class="browse">
        <input type="search" placeholder="Search" class="record-search">
            <select name="" id="">
                <option value="">Status</option>
            </select>
        </div>-->
    </div>

    <div id="dark-overlay" class="hidden"></div>
    
    <div>
    <table width="100%" id="houses">
        <thead>
    <tr>
        <th><span class="las la-sort"></span> S/N</th>
      <th><span class="las la-sort"></span> Recipe</th>
      <th><span class="las la-sort"></span> Category</th>
      <th><span class="las la-sort"></span> Diet Type</th>
      <th><span class="las la-sort"></span> Cuisine</th>
      <th><span class="las la-sort"></span> Prep Time</th>
      <th><span class="las la-sort"></span> Cooking Time</th>
      <th><span class="las la-sort"></span> Servings</th>
      <th><span class="las la-sort"></span> Actions</th>
    </tr>
  </thead>
        <tbody>
    <?php 
        $sn = 1;
    while ($row = mysqli_fetch_assoc($result)): ?>
      <tr>
          <td><?= $sn++; ?></td>
        <td>
                    <div class="client">
                        <?php if ($row['image_path'] && file_exists('../uploads/' . $row['image_path'])): ?>
            <div class="client-img bg-img" style="background-image: url('../uploads/<?= $row['image_path']; ?>')"></div>
            <?php endif; ?>
                       
                        <div class="client-info">
                            <h4><?= $row['name']; ?></h4>
                        </div>
                    </div>
                </td>
        <td><?= htmlspecialchars($row['category']) ?></td>
        <td><?= htmlspecialchars($row['diet_type']) ?></td>
        <td><?= htmlspecialchars($row['cuisine']) ?></td>
        <td><?= htmlspecialchars($row['prep_time']) ?> mins</td>
        <td><?= htmlspecialchars($row['cooking_time']) ?> mins</td>
        <td><?= htmlspecialchars($row['servings']) ?></td>
        <td class="actions">
          <a href="edit_recipe.php?auth_id=<?= $row['recipe_id'] ?>" class="edit"><i class="fa fa-pencil"></i> Edit</a>
          <a href="view_recipe.php?id=<?= $row['recipe_id'] ?>" class="view"><i class="fa fa-eye"></i> View</a>
          <a href="#" data-id="<?= $row['recipe_id'] ?>" class="delete"><i class="fa fa-trash"></i> Delete</a>
          
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
    </table>
</div>

</div>
</div>

</main>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>

document.querySelectorAll('.delete').forEach(btn => {
  btn.addEventListener('click', function(e) {
    e.preventDefault();
    const recipeId = this.dataset.id;

    Swal.fire({
      title: 'Delete Recipe?',
      text: 'This action cannot be undone.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ef4444',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        fetch('../ajax/delete_recipe.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: 'id=' + encodeURIComponent(recipeId)
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            Swal.fire('Deleted!', data.message, 'success').then(() => location.reload());
          } else {
            Swal.fire('Error!', data.message, 'error');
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