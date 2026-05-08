<?php
include "includes/autoload.php";

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: login.php");
    exit;
}

include "includes/header.php";
$recommended_recipes = get_recommendations($conn, $user_id);
?>

    <section id="popular-recipes">
    <h2>Recommended Recipes</h2>
    <p style="text-align:center;margin:1rem auto">Recommended recipes based on your preferences.</p>
    <div class="popular-recipes">
    <?php if (empty($recommended_recipes)): ?>
        <div class="no-recommend">
            <div>
                <img src="uploads/img/no-recommendation3.png">
            </div>
            <p>No recommendations.</p>
        </div>
        
    <?php else: ?>
        <?php foreach ($recommended_recipes as $recipe): ?>
    <?php 

    // Fetch recipe with category
    $query = "SELECT r.*, c.name AS category_name 
              FROM recipes r
              LEFT JOIN categories c ON r.category_id = c.category_id
              WHERE r.recipe_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $recipe['recipe_id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    // Set fallback image and category
    $image = !empty($recipe['image_path']) ? $recipe['image_path'] : 'uploads/img/recipe-bg.jpeg';
    $category = !empty($row['category_name']) ? $row['category_name'] : 'Uncategorized';

    // Fetch rating and comment count
    $rating_sql = "SELECT ROUND(AVG(rating),1) AS avg_rating, COUNT(*) AS review_count 
                   FROM reviews WHERE recipe_id = ?";
    $rating_stmt = mysqli_prepare($conn, $rating_sql);
    mysqli_stmt_bind_param($rating_stmt, "i", $recipe['recipe_id']);
    mysqli_stmt_execute($rating_stmt);
    $rating_result = mysqli_stmt_get_result($rating_stmt);
    $rating_data = mysqli_fetch_assoc($rating_result);

    $avg_rating = isset($rating_data['avg_rating']) ? round($rating_data['avg_rating']) : 0;
    $review_count = $rating_data['review_count'];
    $recipe_id = $recipe["recipe_id"];
    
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
            <img src="uploads/<?= $image ?>" alt="<?= htmlspecialchars($recipe['name']) ?>">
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
            <span class="category"><?= htmlspecialchars($category) ?></span>
            <h3><?= htmlspecialchars($recipe['name']) ?></h3>
            <p><?= htmlspecialchars(truncateString($recipe['description'], 70)) ?></p>
            
            <div class="rating">
                <?php if ($review_count > 0): ?>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa fa-star<?= $i <= $avg_rating ? '' : '-o' ?>"></i>
                    <?php endfor; ?>
                <?php else: ?>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa fa-star-o"></i>
                    <?php endfor; ?>
                    <span style="margin-left: 5px; font-size: 0.9em; color: #777;">Not rated</span>
                <?php endif; ?>
            </div>

            <div class="extra">
                <span class="date"><i class="fa fa-clock"></i> <?= date('F j, Y', strtotime($recipe['created_at'])) ?></span>
                <span class="comments"><i class="fas fa-commenting"></i> <?= $review_count ?> review<?= $review_count == 1 ? '' : 's' ?></span>
            </div>
        </div>
    </div>
<?php endforeach; ?>
    <?php endif; ?>
        </div>
        </section>
<?php include "includes/footer.php"; ?>
