<?php 
    include "includes/autoload.php"; 
    
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
    include "includes/header.php";

$user_id = $_SESSION['user_id'];

$query = "
    SELECT 
        r.*, 
        c.name AS category_name,
        COALESCE(AVG(rv.rating), 0) AS avg_rating,
        COUNT(rv.review_id) AS review_count
    FROM user_favorites uf
    JOIN recipes r ON uf.recipe_id = r.recipe_id
    LEFT JOIN categories c ON r.category_id = c.category_id
    LEFT JOIN reviews rv ON r.recipe_id = rv.recipe_id
    WHERE uf.user_id = ?
    GROUP BY r.recipe_id
    ORDER BY r.created_at DESC
";
?>
<!-- <style>
    .popular-recipes:has(.card:nth-last-child(-n + 3)) {
  grid-template-columns: repeat(auto-fit, minmax(30rem, 30rem));
  /* justify-self: center; */
    justify-self: start;
  }
  @media (max-width: 768px) {
    .popular-recipes:has(.card:nth-last-child(-n + 3)) {
  grid-template-columns: repeat(auto-fit, minmax(30rem, 30rem));

    justify-self: center;
  }
  }
</style> -->
<section id="popular-recipes">
    <h2>My Favorites</h2>   
    <div class="popular-recipes">
<?php        
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $recipe_id = $row["recipe_id"];
        $image = !empty($row['image_path']) ? $row['image_path'] : 'img/recipe-bg.jpeg';
        $category = htmlspecialchars($row['category_name'] ?? 'Uncategorized');
        $name = htmlspecialchars($row['name']);
        $description = htmlspecialchars($row['description']);
        $date = date("F d, Y", strtotime($row['created_at']));
        $rating = round($row['avg_rating']);
        $comments = $row['review_count'];
        ?>

        <div class="card" data-aos="flip-right">
            <div class="img" data-aos="zoom-in" data-aos-delay="200">
                <img src="uploads/<?= $image ?>" alt="<?= $name ?>">
                <div class="icons">
                    <a href="recipe_details.php?auth_id=<?= encryptor('encrypt', $recipe_id); ?>">
                       <i class="fas fa-utensils"></i>
                    </a>
                    <i 
                        class="fa fa-heart favorited" 
                        data-recipe-id="<?= $recipe_id ?>" 
                        style="cursor:pointer; color: red;"
                        title="Unfavorite"
                    ></i>
                </div>
            </div>
            <div class="card-body">
                <span class="category"><?= $category ?></span>
                <h3><?= truncateString($name, 15); ?></h3>
            <p><?= truncateString($description, 50); ?></p>
                <div class="rating">
                    <?php if ($comments > 0): ?>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fa fa-star<?= $i <= $rating ? '' : '-o' ?>"></i>
                        <?php endfor; ?>
                    <?php else: ?>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fa fa-star-o"></i>
                        <?php endfor; ?>
                        <span style="margin-left: 5px; font-size: 0.9em; color: #777;">(Not rated)</span>
                    <?php endif; ?>
                </div>
                <div class="extra">
                    <span class="date"><i class="fa fa-clock"></i> <?= $date ?></span>
                    <span class="comments"><i class="fas fa-commenting"></i> <?= $comments ?> review<?= $comments == 1 ? '' : 's' ?></span>
                </div>
            </div>
        </div>

        <?php
    }
} else {
    echo '
    <div class="no-favorite">
            <div>
                <img src="uploads/img/no-favorite.png">
            </div>
            <p>You have no favorite recipes yet.</p></div>';
}
?>
</div>
</section>

<?php 
    include "includes/footer.php";
?>