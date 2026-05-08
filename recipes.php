<?php 
    include "includes/autoload.php"; 
    include "includes/header.php";
?>

<section id="popular-recipes">
      <h2>Popular Recipes</h2>
      <div class="popular-recipes">
          
        <?php
$query = "
    SELECT 
        r.*, 
        c.name AS category_name,
        COALESCE(AVG(rv.rating), 0) AS avg_rating,
        COUNT(rv.review_id) AS review_count
    FROM recipes r
    LEFT JOIN categories c ON r.category_id = c.category_id
    LEFT JOIN reviews rv ON r.recipe_id = rv.recipe_id
    GROUP BY r.recipe_id
    ORDER BY rand()
";

$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $recipe_id = $row["recipe_id"];
    $image = !empty($row['image_path']) ? $row['image_path'] : 'uploads/img/recipe-bg.jpeg';
    $category = !empty($row['category_name']) ? $row['category_name'] : 'Uncategorized';
    $name = htmlspecialchars($row['name']);
    $description = htmlspecialchars($row['description']);
    $date = date("F d, Y", strtotime($row['created_at']));
    $rating = round($row['avg_rating']);
    $comments = $row['review_count'];
    
    // Check if this recipe is favorited by the user
$user_id = $_SESSION['user_id'] ?? 0;
$favorited = false;

if ($user_id) {
    $favQuery = "SELECT 1 FROM user_favorites WHERE user_id = ? AND recipe_id = ?";
    $stmt = mysqli_prepare($conn, $favQuery);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $recipe_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $favorited = mysqli_stmt_num_rows($stmt) > 0;
}
    ?>

    <div class="card" data-aos="flip-right">
        <div class="img" data-aos="zoom-in" data-aos-delay="200">
            <img src="uploads/<?= $image ?>" alt="<?= $name ?>">
            <div class="icons">
    <a href="recipe_details.php?auth_id=<?= encryptor('encrypt', $recipe_id); ?>"><i class="fas fa-utensils"></i></a>
    <i 
        class="fa fa-heart <?= $favorited ? 'favorited' : 'not-favorited' ?>" 
        data-recipe-id="<?= $recipe_id ?>" 
        style="cursor:pointer; color: <?= $favorited ? 'red' : 'gray' ?>;"
        title="<?= $favorited ? 'Unfavorite' : 'Save as favorite' ?>"
    ></i>
</div>
        </div>
        <div class="card-body">
            <span class="category"><?= $category ?></span>
            <h3><?= truncateString($name, 15); ?></h3>
            <p><?= truncateString($description, 50); ?></p>
            
            <div class="rating">
    <?php if ($row['review_count'] > 0): ?>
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
?>
    </div>
  </section> 

<?php 
    include "includes/footer.php";
?>
    