<?php
    include "header.php";
    
    // Fetch all reviews
$sql = "
  SELECT rv.review_id, rv.rating, rv.comment, rv.created_at,
       r.name AS recipe_name,
       u.full_name
FROM reviews rv
JOIN recipes r ON rv.recipe_id = r.recipe_id
JOIN users u ON rv.user_id = u.user_id
ORDER BY rv.created_at DESC
";
$result = mysqli_query($conn, $sql);

?>
<style>

    th, td {
        white-space:nowrap;
    }
    .delete {
      padding: 5px 10px;
      border-radius: 12px;
      font-size:1rem;
      color: #fff;
    }
    .actions .view {
        background: orange;
    }
    .delete {
        background: red;
    }
    .actions .edit {
        background:blue;
    }
</style>
<main>
<div class="page-header">
    <h1>Reviews</h1>
    <small>Home <i class="las la-angle-right"></i> <a href="reviews.php">Reviews</a></small>
    <!-- <a href="add-product.php"><i class="las la-plus"></i> Add Product</a> -->
</div>

<div class="page-content">
    <div class="records table-responsive">

    <div id="dark-overlay" class="hidden"></div>
    
    <div>
    <table width="100%" id="houses">
        <thead>
    <tr>
        <th><span class="las la-sort"></span> S/N</th>
      <th><span class="las la-sort"></span> Recipe</th>
      <th><span class="las la-sort"></span> User</th>
      <th><span class="las la-sort"></span> Rating</th>
      <th><span class="las la-sort"></span> Comment</th>
      <th><span class="las la-sort"></span> Date</th>
      <th><span class="las la-sort"></span> Actions</th>
    </tr>
  </thead>
        <tbody>
    <?php
    $sn = 1;
    while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
      <td><?= $sn++; ?></td>  
      <td><?= htmlspecialchars($row['recipe_name']) ?></td>
      <td><?= htmlspecialchars($row['full_name']) ?></td>
      <td><?= str_repeat("⭐", $row['rating']) ?> (<?= $row['rating'] ?>)</td>
      <td><?= htmlspecialchars(mb_strimwidth($row['comment'], 0, 40, '...')) ?></td>
      <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
      <td>
        <a href="#" data-id="<?= $row['review_id'] ?>" class="delete">Delete</a>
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
    const reviewId = this.dataset.id;

    Swal.fire({
      title: 'Delete Review?',
      text: 'This action cannot be undone.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ef4444',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        fetch('../ajax/delete_review.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: 'id=' + encodeURIComponent(reviewId)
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