<?php 
    include "includes/autoload.php"; 

$category_id = encryptor("decrypt", $_GET["auth_id"]);
// Fetch category name
$cat_query = mysqli_query($conn, "SELECT name FROM categories WHERE category_id = $category_id");
$cat_row = mysqli_fetch_assoc($cat_query);

$category_name = $cat_row['name'] ?? 'Unknown';

include "includes/header.php";

?>
<style>
    .topic {
  background-color: var(--black);
  padding: 3rem 2rem;
  border-radius: .5rem;
  margin: 1rem;
  border-left:3px solid var(--theme)
}
.topic .heading {
  text-align: left;
  padding: 0;
  font-size:2.5rem;
  font-weight:600;
}
.navigations a,
.navigations span,
.navigations .fa {
  font-size: 1.2rem;
  color: var(--text);
  margin-left: 0.5rem;
}
.navigations a,
.navigations a .fa {
  color: var(--text);
}

</style>
    <div class="topic">
    <h2 class="heading"><?= $category_name; ?></h2>
    <div class="navigations">
      <a href="index.php">Home</a>
      <i class="fa fa-angle-right"></i>
      <span>Category</span>
      <i class="fa fa-angle-right"></i>
      <span><?= $category_name; ?></span>
    </div>
  </div>
  
  <section id="popular-recipes">
      <div class="popular-recipes">
  <?php
$category_id = encryptor("decrypt", $_GET["auth_id"]);

$query = "
    SELECT 
        r.*, 
        c.name AS category_name,
        COALESCE(AVG(rv.rating), 0) AS avg_rating,
        COUNT(rv.review_id) AS review_count
    FROM recipes r
    JOIN categories c ON r.category_id = c.category_id
    LEFT JOIN reviews rv ON r.recipe_id = rv.recipe_id
    WHERE r.category_id = ?
    GROUP BY r.recipe_id
    ORDER BY r.created_at DESC
";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $category_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$user_id = $_SESSION['user_id'] ?? 0;

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $recipe_id = $row["recipe_id"];
        $image = !empty($row['image_path']) ? $row['image_path'] : 'img/recipe-bg.jpeg';
        $category = htmlspecialchars($row['category_name']);
        $name = htmlspecialchars($row['name']);
        $description = htmlspecialchars($row['description']);
        $date = date("F d, Y", strtotime($row['created_at']));
        $rating = round($row['avg_rating']);
        $comments = $row['review_count'];

        // Check if this recipe is favorited by the user
        $favorited = false;
        if ($user_id) {
            $favQuery = "SELECT 1 FROM user_favorites WHERE user_id = ? AND recipe_id = ?";
            $favStmt = mysqli_prepare($conn, $favQuery);
            mysqli_stmt_bind_param($favStmt, "ii", $user_id, $recipe_id);
            mysqli_stmt_execute($favStmt);
            mysqli_stmt_store_result($favStmt);
            $favorited = mysqli_stmt_num_rows($favStmt) > 0;
            mysqli_stmt_close($favStmt);
        }
        ?>
        <div class="card" data-aos="flip-right">
            <div class="img" data-aos="zoom-in" data-aos-delay="200">
                <img src="uploads/<?= $image ?>" alt="<?= $name ?>">
                <div class="icons">
                    <a href="recipe_details.php?auth_id=<?= encryptor('encrypt', $recipe_id); ?>">
                        <i class="fas fa-utensils"></i>
                    </a>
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
    ?>
    <div class="no-recipe">
            <div>
                <img src="uploads/img/no-recipe2.png">
            </div>
        <p>No recipe for this category yet!</p>
    </div>
    <?php
}
?>
    </div>
    </section>
  
<?php 
    include "includes/footer.php";
?>