<?php
require '../includes/autoload.php'; // adjust path as needed

$recipe_id = (int) ($_GET['recipe_id'] ?? 0);

$query = "SELECT r.rating, r.comment, r.created_at, u.full_name
          FROM reviews r
          JOIN users u ON r.user_id = u.user_id
          WHERE r.recipe_id = ?
          ORDER BY r.created_at DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

ob_start();

if (mysqli_num_rows($result) > 0):
  while ($review = mysqli_fetch_assoc($result)):
    $full_name = htmlspecialchars($review['full_name']);
    $rating = (int) $review['rating'];
    $comment = nl2br(htmlspecialchars($review['comment']));
?>
  <div class="comment" data-aos="flip-right">
    <p><strong><?= $full_name ?></strong></p>
    <div class="rating">
      <?php for ($i = 1; $i <= 5; $i++): ?>
        <i class="fa fa-star<?= $i <= $rating ? '' : '-o' ?>"></i>
      <?php endfor; ?>
      (<?= $rating ?>)
    </div>
    <p>"<?= $comment ?>"</p>
  </div>
<?php
  endwhile;
else:
?>
  <div class="no-comment">
    <div>
      <img src="uploads/img/no-comment.png">
    </div>
    <p class="no-comments">No reviews yet. Be the first to rate this recipe!</p>
  </div>
<?php
endif;

echo ob_get_clean();
?>