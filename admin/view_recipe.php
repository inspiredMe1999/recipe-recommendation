<?php
include 'header.php';

$recipe_id = $_GET['id'] ?? 0;

// Fetch recipe
$sql = "
  SELECT r.*, c.name AS category
  FROM recipes r
  LEFT JOIN categories c ON r.category_id = c.category_id
  WHERE r.recipe_id = ?
";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$recipe = mysqli_fetch_assoc($result);

if (!$recipe) {
  die("Recipe not found.");
}

// Get ingredients + quantities
$ingredients = [];
$res = mysqli_query($conn, "
  SELECT i.name, ri.quantity
  FROM recipe_ingredients ri
  JOIN ingredients i ON ri.ingredient_id = i.ingredient_id
  WHERE ri.recipe_id = $recipe_id
");
while ($row = mysqli_fetch_assoc($res)) {
  $ingredients[] = $row;
}

// Get nutrition
$nutrition = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM nutrition_facts WHERE recipe_id = $recipe_id"));

$avg = mysqli_fetch_assoc(mysqli_query($conn, "
  SELECT ROUND(AVG(rating), 1) AS average_rating
  FROM reviews
  WHERE recipe_id = $recipe_id
"));
$average_rating = $avg['average_rating'] ?? 'N/A';
?>

<style>

    .container {
      min-height:100vh;
      min-height:100dvh;
      background:var(--bg);
      padding:1rem;
    }
    .flex {
      display:flex;
      flex-direction: row-reverse;
      justify-content:space-between;
    }
    .recipe-con {
        display: flex;
        align-items:center;
        padding: .5rem;
      /* //max-width: 1200px; */
      margin: auto;
      gap: 1rem;
    }
    .recipe-header {
      flex:1 0 35%;
    }
    
    .recipe-header img {
      width: 100%;
      height:25rem;
      object-fit: cover;
      border-radius: 10px;
    }
    .recipe-content {
      padding: 1rem 0;
      
    }
    .recipe-content h1 {
      margin-bottom: .5rem;
      color: var(--text);
      font-size:1.3rem;
      letter-spacing:2px;
    }
    .recipe-content h1 + p {
        font-size:1rem;
        margin-bottom:1rem;
        letter-spacing:1px;
    }
    .main-con {
      flex:1 0 65%;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      background:var(--card);
      padding:1rem .5rem;
      height:auto;
    }
    .meta {
      color: var(--text);
      display:flex;
      justify-content:space-between;
      align-items:center;
      flex-wrap:wrap;
      gap:1rem;
    }
    .meta span {
      font-size:15px;
    }
    .detail {
        /* background:red; */
        text-align:center;
        padding:10px;
    }
    .detail p, .nutrition .fact p {
        font-size:16px;
        font-weight:600;
        color:var(--main-color)
    }
    .section {
      margin-bottom: 15px;
      padding:10px;
    }
    .section h3, .nutrition h3, .accompaniment h3 {
      margin-bottom: 10px;
      color: var(--text);
      font-size:20px;
      padding:15px 0 0;
      letter-spacing:2px;
    }
    h5{
        font-size:16px;
        margin-bottom:15px;
    }
    .instruction ul {
      margin-left: 20px;
    }
    .instruction ul li {
        color:var(--text);
        list-style-type: disc;
        font-size: 16px;
        margin-bottom:15px;
    }
    ol p {
        margin-bottom:15px;
    }
    li h4 {
        font-size:20px;
        padding:.5rem auto;
    }
    li p , .nutrition p, .accompaniment p {
        font-size: 16px;
        font-weight:300;
        /* color:var(--text); */
        letter-spacing:1px;
    }
    
    #review-form .rating {
        display:flex;
        justify-content:center;
        gap:1rem;
        flex-direction:row-reverse;
    }
    #review-form {
        background:var(--card);
        padding:1rem;
    }
    #review-form button {
        margin-top: 15px;
        padding: .5rem 1rem;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size:18px;
        color:#fff;
        background:var(--theme);
    }
    #review-form textarea {
        padding:.5rem 1rem;
        background:lightgray;
        color:black
    }
    .average-rating {
      text-align:center;
    }
    .nutrition h3, .nutrition p {
      margin-top:1rem;
    }
    .nutrition .facts {
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:1rem;
      flex-wrap:wrap;
    }
    .nutrition .fact {
      text-align:center;
    }
    .nutrition span {
      font-size:14px;
    }
    @media (max-width: 768px) {
      .recipe-con {
        flex-direction: column;
      }
      .flex {
        flex-direction: column;
      }

      /* .recipe-header, .main-con {
        flex: 1;
      } */
    }
  </style>

<div class="container">
<div class="page-header">
    <h1>View Recipe</h1>
    <small>Home <i class="las la-angle-right"></i> <a href="recipes.php">Recipes</a> <i class="las la-angle-right"></i> <a href="view_recipe.php">View Recipe</a></small>
    <!-- <a href="add-product.php"><i class="las la-plus"></i> Add Product</a> -->
</div>
  <div class="recipe-con">
    <?php

      // Get ingredients
      $ingredients_query = "SELECT i.name, ri.quantity FROM recipe_ingredients ri
                            JOIN ingredients i ON ri.ingredient_id = i.ingredient_id
                            WHERE ri.recipe_id = $recipe_id";
      $ingredients_result = mysqli_query($conn, $ingredients_query);

      $instructions = explode(PHP_EOL, $recipe['instructions']);

      // Get similar recipes
      $similar_recipes = [];
      $sim_query = "SELECT * FROM recipes 
                  WHERE category_id = ? AND recipe_id != ? LIMIT 4";
      $stmt = mysqli_prepare($conn, $sim_query);
      mysqli_stmt_bind_param($stmt, "ii", $recipe['category_id'], $recipe_id);
      mysqli_stmt_execute($stmt);
      $sim_result = mysqli_stmt_get_result($stmt);
      while ($row = mysqli_fetch_assoc($sim_result)) {
        $similar_recipes[] = $row;
      }
    ?>
    <div class="recipe-header">
      <img src="../uploads/<?= $recipe['image_path']; ?>" alt="<?= htmlspecialchars($recipe['name']) ?>">
    </div>

    <div class="recipe-content">
        <div class="main-con">
          <h1><?= htmlspecialchars($recipe['name']) ?></h1>
        
          <p><?= nl2br(htmlspecialchars($recipe['description'])) ?></p>
      
          <div class="meta">
            <div class="detail">
                <p><i class="fas fa-list"></i> Category</p>
                <span><?= htmlspecialchars($recipe['category']) ?></span>
            </div>
          
            <div class="detail">
                <p><i class="fas fa-carrot"></i> Diet Type</p>
                <span><?= htmlspecialchars($recipe['diet_type']) ?></span>
            </div>
            
            <div class="detail">
                <p><i class="fas fa-globe"></i> Cuisine</p>
                <span><?= htmlspecialchars($recipe['cuisine']) ?></span>
            </div>
            
            <div class="detail">
                <p><i class="fas fa-clock"></i> Prep Time</p>
                <span><?= htmlspecialchars($recipe['prep_time']) ?> mins</span>
            </div>
          
            <div class="detail">
                <p><i class="fas fa-kitchen-set"></i> Cooking Time</p>
                <span><?= htmlspecialchars($recipe['cooking_time']) ?> mins</span>
            </div>
            
            <div class="detail">
                <p><i class="fas fa-users"></i> Servings</p>
                <span><?= htmlspecialchars($recipe['servings']) ?></span>
            </div>
          </div>

          <div class="nutrition">
            <h3>Nutritional Facts</h3>
            <p>Nutrition is based on per serving</p>
            <div class="facts">
              <?php
                  $sql = mysqli_prepare($conn, "SELECT * FROM nutrition_facts WHERE recipe_id = ?");
                  mysqli_stmt_bind_param($sql, "i", $recipe_id);
                  mysqli_stmt_execute($sql);
                  $result = mysqli_stmt_get_result($sql);
                    
                  //fetch the results of the query 
                  $row = mysqli_fetch_assoc($result);
              ?>
              <div class="fact">
                <p>Calories</p>
                <span><?=  (!isset($row["calories"])) ? "Null" : $row["calories"]; ?></span>
              </div>
              <div class="fact">
                <p>Fat</p>
                <span><?=  (!isset($row["fat"])) ? "Null" : $row["fat"]; ?> (g)</span>
              </div>
              <div class="fact">
                <p>Carbs</p>
                <span><?=  (!isset($row["carbohydrates"])) ? "Null" : $row["carbohydrates"]; ?> (g)</span>
              </div>
              <div class="fact">
                <p>Protein</p>
                <span><?=  (!isset($row["protein"])) ? "Null" : $row["protein"]; ?> (g)</span>
              </div>
            </div>
          </div>
      
          <?php if (!empty($recipe['accompaniments'])): ?>
            <div class="accompaniments">
              <div class="accompaniment">
                <h3>Accompaniments</h3>
                <p><?= nl2br(htmlspecialchars($recipe['accompaniments'])) ?></p>
              </div>
            </div>
          <?php endif; ?>
      
        </div>
      </div>
    </div>

    <div class="flex instruction" data-aos="fade-up" data-aos-delay="100">
      <section class="section" style="flex:1">
        <h3>Ingredients</h3>
        <ul>
          <?php while ($row = mysqli_fetch_assoc($ingredients_result)): ?>
            <li><?= htmlspecialchars($row['quantity']) ?>  (<?= htmlspecialchars($row['name']) ?>)</li>
          <?php endwhile; ?>
        </ul>
      </section>

      <section class="section" style="flex:2">
        <h3>Directions</h3>
        <ol>
          <?php 
          $num = 1;
          foreach ($instructions as $step): ?>
            <li>
                <h5>Step <?=$num++ ?></h5>
                <p><?= htmlspecialchars(trim($step)) ?></p>
            </li>
          <?php endforeach; ?>
        </ol>
      </section>
    </div>
  </div>
</div>

<script>
  function aosInit() {
  AOS.init({
    duration: 600,
    easing: "ease-in-out",
    once: false,
    mirror: false,
  });
}

window.addEventListener("load", aosInit);
</script>
          </body>
          </html>