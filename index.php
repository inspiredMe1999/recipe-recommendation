<?php 
    include "includes/autoload.php"; 
    include "includes/header.php";

?>
<section class="section hero" id="hero">
  <div>
    <h1 data-aos="fade-up">Find Recipes You'll Love</h1>
    <p data-aos="fade-up" data-aos-delay="100">Personalized recommendations based on your taste and dietary goals</p>
    
      <button data-aos="fade-up" data-aos-delay="200"><a href="recipes.php">Explore More</a> <i class="fa fa-long-arrow-right"></i></button>
    </div>
  </section>  
  
  <section id="features">
      <h2 data-aos="zoom-in">Features</h2>
      <div class="features">
  <div class="feature" data-aos="fade-right" data-aos-delay="100">
    <i class="fas fa-search feature-icon"></i>
    <h3>Smart Search</h3>
    <p>Find recipes by ingredients and meals</p>
  </div>

  <div class="feature" data-aos="fade-right" data-aos-delay="200">
    <i class="fas fa-lightbulb feature-icon"></i>
    <h3>Recipe Recommendations</h3>
    <p>Get recipes that match your preferences and history.</p>
  </div>

  <div class="feature" data-aos="fade-right" data-aos-delay="300">
    <i class="fas fa-box-open feature-icon"></i>
    <h3>Pantry Matching</h3>
    <p>Use what you have to cook something amazing.</p>
  </div>

  <div class="feature" data-aos="fade-right" data-aos-delay="400">
    <i class="fas fa-seedling feature-icon"></i>
    <h3>Diet Friendly</h3>
    <p>Vegetarian, vegan, non-vegetarian, low carb, gluten-free — we’ve got you covered.</p>
  </div>
  </div>
  </section>  
  
  <section id="how-it-works">
      <h2 data-aos="fade-up">How it Works</h2>
      <div class="howitworks">
  <div class="step" data-aos="zoom-in" data-aos-delay="100">
    <h4><i class="fas fa-sliders-h step-icon"></i> Step 1</h4>
    <p>Set your preferences</p>
  </div>

  <div class="step" data-aos="zoom-in" data-aos-delay="200">
    <h4><i class="fas fa-lightbulb step-icon"></i> Step 2</h4>
    <p>Get recommendations that suit your preferences</p>
  </div>

  <div class="step" data-aos="zoom-in" data-aos-delay="300">
    <h4> <i class="fas fa-search step-icon"></i> Step 3</h4>
    <p>Search for recipes based on ingredients and meals</p>
  </div>

  <div class="step" data-aos="zoom-in" data-aos-delay="400">
    <h4><i class="fas fa-heart step-icon"></i> Step 4</h4>
    <p>Save and cook your favorites</p>
  </div>
  </div>
  </section>  
  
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
            <img src="uploads/<?= $image ?>" alt="<?= $name; ?>">
            <div class="icons">
    <a href="recipe_details.php?auth_id=<?= encryptor('encrypt', $recipe_id); ?>" title="View Recipe"><i class="fas fa-utensils"></i></a>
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
  
<?php include "includes/footer.php"; ?>