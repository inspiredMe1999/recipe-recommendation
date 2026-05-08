<?php 
include "includes/autoload.php";
    
$recipe_id = encryptor("decrypt", $_GET["auth_id"]);

/*$sql = mysqli_prepare($conn, "SELECT * FROM recipes WHERE recipe_id = ?");
mysqli_stmt_bind_param($sql, "i", $recipe_id);
mysqli_stmt_execute($sql);
$result = mysqli_stmt_get_result($sql);
  
//fetch the results of the query 
$row = mysqli_fetch_assoc($result);

// Check if recipe was found
if (!$row) {
    header("Location: index.php");
    exit();
}*/

$query = "SELECT r.*, c.name AS category_name FROM recipes r
            LEFT JOIN categories c ON r.category_id = c.category_id
            WHERE r.recipe_id = ?";

  $stmt = mysqli_prepare($conn, $query);
  mysqli_stmt_bind_param($stmt, "i", $recipe_id);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $recipe = mysqli_fetch_assoc($result);

  if (!$recipe) {
    header('Location: index.php');
    exit;
  }
  
// Fetch all ratings
$rating_query = "SELECT rating, COUNT(*) as count FROM reviews WHERE recipe_id = ? GROUP BY rating";
$stmt = mysqli_prepare($conn, $rating_query);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$total_reviews = 0;
$total_score = 0;
$ratings_distribution = array_fill(1, 5, 0);

while ($row = mysqli_fetch_assoc($result)) {
    $ratings_distribution[$row['rating']] = $row['count'];
    $total_reviews += $row['count'];
    $total_score += $row['rating'] * $row['count'];
}

$average_rating = $total_reviews > 0 ? round($total_score / $total_reviews, 1) : 0;

include "includes/header.php"; 
?>

  <style>
    .container {
      min-height:100vh;
      min-height:100dvh;
      background:var(--bg);
      padding:2rem;
    }
    .flex {
      display:flex;
      justify-content:space-between;
      gap:1rem
    }
    .flex.instruction {
      flex-direction: row-reverse;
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
      height:40rem;
      object-fit: cover;
      border-radius: 10px;
    }
    .recipe-content {
      padding: 2rem 0;
      
    }
    .recipe-content h1 {
      margin-bottom: 1rem;
      color: var(--text);
      font-size:2.5rem;
      letter-spacing:2px;
    }
    .recipe-content h1 + p {
        font-size:1.6rem;
        margin-bottom:2rem;
        letter-spacing:1px;
    }
    .main-con {
      flex:1 0 65%;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      background:var(--card);
      padding:2.5rem 1.5rem;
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
      font-size:1.5rem;
    }
    .detail {
        //background:red;
        text-align:center;
        padding:1rem;
    }
    .detail p, .nutrition .fact p {
        font-size:1.7rem;
        font-weight:600;
        color:var(--theme)
    }
    .section {
      margin-bottom: 2rem;
      padding:1rem;
    }
    .section h3, .nutrition h3, .accompaniment h3 {
      margin-bottom: 10px;
      color: var(--text);
      font-size:2.4rem;
      padding:2rem 0 0;
      letter-spacing:2px;
    }
    h5{
        font-size:1.7rem;
        margin-bottom:1rem;
    }
    ul {
      margin-left: 20px;
    }
    ul li {
        color:var(--text);
        list-style-type: disc;
        font-size: 1.6rem;
        margin-bottom:2.5rem;
    }
    ol p {
        margin-bottom:2rem;
    }
    li h4 {
        font-size:1.8rem;
        padding:.5rem auto;
    }
    li p , .nutrition p, .accompaniment p {
        font-size: 1.6rem;
        font-weight:300;
        color:var(--text);
        letter-spacing:1px;
    }
    
    #review-form .rating {
        display:flex;
        justify-content:center;
        gap:2rem;
        flex-direction:row-reverse;
    }
    #review-form {
        background:var(--card);
        padding:1.5rem;
    }
    #review-form button {
        margin-top: 2rem;
        padding: 1rem 2rem;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size:1.8rem;
        color:#fff;
        background:var(--theme);
    }
    #review-form textarea {
        padding:1rem 1.5rem;
        background:lightgray;
        color:black
    }
    .average-rating {
      text-align:center;
    }
    .nutrition h3 {
      margin-top:2rem;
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
      font-size:1.4rem;
    }
    .rating-rows {
      flex-direction: column
    }
    .rating-rows, .rating-rows .rating-row {
      display:flex;
      align-items:center;
    }
    .rating-row > span {
      padding:.5rem;
      font-size:1.4rem
    }
    .progress {
      background:lightgray;
      width:28rem;
      height:1rem;
      position:relative;
    }
    .progress span {
      position:absolute;
      left:0;
      top:0;
      background:var(--theme);
      height:100%;
      width:0
    }
    .instruction {
      background:var(--card);
      padding:1rem
    }
    #comment {
      width: 100%;
      background:var(--bg);
      padding:1rem;
    }
    .comments {
      display:flex;
      align-items:center;
      gap:1rem;
      overflow:scroll;
      /* width:min(90%, 100px); */
      margin:auto;
      padding:1rem 0;
      /* background:red; */
    }
    .comment {
      padding:1rem;
      background:var(--card);
      flex:0 0 30rem;
    }
    .average-rating {
      margin: 2rem auto
    }
    .ave-rating {
      font-size:1.3rem;
      letter-spacing:1px;
    }
    #review-form .average-rating .rating {
        flex-direction:row;
    }
    .rating input { display: none; }
    .rating label { font-size: 24px; color: lightgray; cursor: pointer; }
    .rating input:checked ~ label, .rating label:hover, .rating label:hover ~ label { color: gold; }
    @media (max-width: 768px) {
      .recipe-con {
        flex-direction: column;
      }
      .flex {
        flex-direction: column;
      }
    .flex.instruction {
      flex-direction: column;
    }

      /* .recipe-header, .main-con {
        flex: 1;
      } */
    }
  </style>
  <div class="container">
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

<div class="recipe-header" data-aos="fade-down">
  <img src="uploads/<?= $recipe['image_path'] ? $recipe['image_path'] : 'uploads/img/placeholder.png' ?>" alt="<?= htmlspecialchars($recipe['name']) ?>">
</div>

<div class="recipe-content" data-aos="fade-down" data-aos-delay="100">
    <div class="main-con">
      <h1><?= htmlspecialchars($recipe['name']) ?></h1>
    
      <p><?= nl2br(htmlspecialchars($recipe['description'])) ?></p>
  
      <div class="meta">
        <div class="detail">
            <p><i class="fas fa-list"></i> Category</p>
            <span><?= htmlspecialchars($recipe['category_name']) ?></span>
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
            <span><?= (!isset($row["calories"])) ? "Null" : $row["calories"]; ?></span>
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
            <h4>Step <?=$num++ ?></h4>
            <p><?= htmlspecialchars(trim($step)) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>
</div>
  
 <section class="section" data-aos="fade-down" data-aos-delay="100">
    <h3>Reviews (<?= $total_reviews ?>)</h3>
    <form method="POST" id="review-form">
        <div class="flex">
            <!-- Rating Form -->
            <div class="rate" style="flex:1">
                <h4><?= htmlspecialchars($recipe["name"]) ?></h4>
                <h5>Rate This Recipe</h5>
                <input type="hidden" name="recipe_id" value="<?= $recipe_id ?>">
                <div class="rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>">
                        <label for="star<?= $i ?>">★</label>
                    <?php endfor; ?>
                </div>

                <div>
                    <h5>My Review</h5>
                    <textarea name="comment" id="comment" rows="5" style="width:100%" placeholder="Leave a comment..."></textarea><br>
                    <button type="submit" id="submit-review" disabled style="background:#ccc; cursor:not-allowed;">Submit</button>
                </div>
            </div>

            <!-- Average Rating -->
            <div class="average-rating" style="flex:1">
                <span class="ave-rating">Average Rating</span>
                <div class="rating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa fa-star<?= $i <= round($average_rating) ? '' : '-o' ?>"></i>
                    <?php endfor; ?>
                </div>
                <span class="ave-rating"><?= $average_rating ?> out of 5</span>
                <p class="total-rating"><?= $total_reviews ?> Rating(s)</p>

                <div class="rating-rows">
                    <?php for ($i = 5; $i >= 1; $i--):
                        $percent = $total_reviews > 0 ? ($ratings_distribution[$i] / $total_reviews) * 100 : 0;
                    ?>
                        <div class="rating-row" data-star="<?= $i ?>">
                            <span><?= $i ?> star</span>
                            <div class="progress" style="flex:1;">
                                <span class="progress-bar" style="width:<?= $percent ?>%"></span>
                            </div>
                            <span class="count"><?= $ratings_distribution[$i] ?></span>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </form>
</section>

  <section id="comment">
    <h3><i class="fa fa-comments"></i> Comments</h3>
    <div class="comments">
      <?php
$query = "SELECT r.rating, r.comment, r.created_at, u.full_name
          FROM reviews r
          JOIN users u ON r.user_id = u.user_id
          WHERE r.recipe_id = ?
          ORDER BY r.created_at DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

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
  
<?php endif; ?>
    </div>
  </section>
  </div>
  
  <?php if(!empty($similar_recipes)): ?>
<section id="popular-recipes">
  <h2>Similar Recipes</h2>
  <div class="popular-recipes">
<?php
// Step 1: Get current recipe's category
$getCategory = mysqli_prepare($conn, "SELECT category_id FROM recipes WHERE recipe_id = ?");
mysqli_stmt_bind_param($getCategory, "i", $recipe_id);
mysqli_stmt_execute($getCategory);
$catResult = mysqli_stmt_get_result($getCategory);
$current = mysqli_fetch_assoc($catResult);
$current_category_id = $current['category_id'];

// Step 2: Get current recipe's ingredient IDs
$getIngredients = mysqli_prepare($conn, "SELECT ingredient_id FROM recipe_ingredients WHERE recipe_id = ?");
mysqli_stmt_bind_param($getIngredients, "i", $recipe_id);
mysqli_stmt_execute($getIngredients);
$ingResult = mysqli_stmt_get_result($getIngredients);

$current_ingredients = [];
while ($row = mysqli_fetch_assoc($ingResult)) {
    $current_ingredients[] = $row['ingredient_id'];
}

// Skip recommendation if no ingredients
if (count($current_ingredients) === 0) {
    echo "<p>No similar recipes available.</p>";
    return;
}

// Step 3: Generate placeholders for IN clause
$placeholders = implode(',', array_fill(0, count($current_ingredients), '?'));

// Step 4: Prepare recommendation query
$sql = "
    SELECT 
        r.recipe_id, r.name, r.description, r.image_path, r.created_at, c.name AS category,
        IFNULL(AVG(rv.rating), 0) AS average_rating,
        COUNT(DISTINCT rv.review_id) AS review_count,
        SUM(CASE WHEN ri.ingredient_id IN ($placeholders) THEN 1 ELSE 0 END) AS shared_ingredients,
        r.category_id
    FROM recipes r
    JOIN recipe_ingredients ri ON r.recipe_id = ri.recipe_id
    LEFT JOIN reviews rv ON r.recipe_id = rv.recipe_id
    LEFT JOIN categories c ON r.category_id = c.category_id
    WHERE r.recipe_id != ?
    GROUP BY r.recipe_id
    HAVING 
        (r.category_id = ? AND shared_ingredients >= 4)
        OR (r.category_id != ? AND shared_ingredients >= 7)
    ORDER BY 
        CASE WHEN r.category_id = ? THEN 0 ELSE 1 END,
        shared_ingredients DESC,
        average_rating DESC
    LIMIT 5
";

// Step 5: Bind parameters dynamically
$stmt = mysqli_prepare($conn, $sql);
$params = array_merge($current_ingredients, [$recipe_id, $current_category_id, $current_category_id, $current_category_id]);
$types = str_repeat('i', count($params));
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$recommendations = mysqli_stmt_get_result($stmt);

// Step 6: Display using your custom card template
while ($row = mysqli_fetch_assoc($recommendations)) {
    $image = htmlspecialchars($row['image_path']);
    $name = htmlspecialchars($row['name']);
    $description = htmlspecialchars($row['description']);
    $category = htmlspecialchars($row['category']);
    $rating = round($row['average_rating']);
    $comments = $row['review_count'];
    $date = date('F j, Y', strtotime($row['created_at']));
    
    $user_id = $_SESSION['user_id'] ?? 0;
    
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
                <a href="recipe_details.php?auth_id=<?= encryptor('encrypt', $row["recipe_id"]); ?>"><i class="fas fa-utensils"></i></a>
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
                <span class=""><i class="fas fa-commenting"></i> <?= $comments ?> review(s)</span>
            </div>
        </div>
    </div>
    <?php
}
?>
  </div>
  </section>
  <?php endif; ?>



<script>
/*document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("review-form");
    const ratingInputs = document.querySelectorAll('input[name="rating"]');
    const commentInput = form.querySelector("textarea[name='comment']");
    const submitBtn = form.querySelector("button[type='submit']");

    function toggleButton() {
        const ratingChecked = [...ratingInputs].some(input => input.checked);
        const commentNotEmpty = commentInput.value.trim() !== "";
        submitBtn.disabled = !(ratingChecked || commentNotEmpty);
        submitBtn.style.backgroundColor = submitBtn.disabled ? "#ccc" : "var(--theme)"; // Change to your theme color
        submitBtn.style.cursor = submitBtn.disabled ? "not-allowed" : "pointer";
    }

    ratingInputs.forEach(input => input.addEventListener("change", toggleButton));
    commentInput.addEventListener("input", toggleButton);
    toggleButton(); // Initial check

    form.addEventListener("submit", function (e) {
        e.preventDefault();
        const formData = new FormData(form);
        const recipe_id = formData.get("recipe_id");

        fetch("ajax/rate_recipe.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            Swal.fire({
                icon: data.status === "success" ? "success" : "error",
                title: data.message
            });

            if (data.status === "success") {
                // Optionally reload average rating section via AJAX
                updateRatingStats(recipe_id);
                //alert(recipe_id)
            }
        });
    });

function updateRatingStats(recipe_id) {
  fetch(`ajax/fetch_average_rating.php?recipe_id=${recipe_id}`)
    .then(response => response.json())
    .then(data => {
      if (data.status === 'success') {
        document.querySelector(".average-rating .ave-rating").innerText = `${data.average} out of 5`;
        document.querySelector(".average-rating .total-rating").innerText = `${data.total} Ratings`;

        for (let i = 1; i <= 5; i++) {
          const row = document.querySelector(`.rating-row[data-star="${i}"]`);
          if (row) {
            row.querySelector(".progress-bar").style.width = data.percentages[i] + '%';
            row.querySelector(".count").innerText = data.counts[i];
          }
        }
      }
    })
    .catch(err => {
      console.error("Failed to fetch rating stats:", err);
    });
}
});*/


document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("review-form");
    const ratingInputs = document.querySelectorAll('input[name="rating"]');
    const commentInput = form.querySelector("textarea[name='comment']");
    const submitBtn = form.querySelector("button[type='submit']");

    function toggleButton() {
        const ratingChecked = [...ratingInputs].some(input => input.checked);
        const commentNotEmpty = commentInput.value.trim() !== "";

        // 🔒 Enable ONLY when both rating and comment are present
        const shouldEnable = ratingChecked && commentNotEmpty;

        submitBtn.disabled = !shouldEnable;
        submitBtn.style.backgroundColor = shouldEnable ? "var(--theme)" : "#ccc";
        submitBtn.style.cursor = shouldEnable ? "pointer" : "not-allowed";
    }

    ratingInputs.forEach(input => input.addEventListener("change", toggleButton));
    commentInput.addEventListener("input", toggleButton);
    toggleButton(); // Initial check

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(form);
        const recipe_id = formData.get("recipe_id");

        fetch("ajax/rate_recipe.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            Swal.fire({
                icon: data.status === "success" ? "success" : "error",
                title: data.message
            });

            if (data.status === "success") {
                updateRatingStats(recipe_id);
                form.reset();
                toggleButton(); // Re-disable after submission
                updateComments(recipe_id)
            }
        });
    });

    function updateRatingStats(recipe_id) {
        fetch(`ajax/fetch_average_rating.php?recipe_id=${recipe_id}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    document.querySelector(".average-rating .ave-rating").innerText = `${data.average} out of 5`;
                    document.querySelector(".average-rating .total-rating").innerText = `${data.total} Ratings`;

                    for (let i = 1; i <= 5; i++) {
                        const row = document.querySelector(`.rating-row[data-star="${i}"]`);
                        if (row) {
                            row.querySelector(".progress-bar").style.width = data.percentages[i] + '%';
                            row.querySelector(".count").innerText = data.counts[i];
                        }
                    }
                }
            })
            .catch(err => {
                console.error("Failed to fetch rating stats:", err);
            });
    }
    
    function updateComments(recipe_id) {
  fetch(`ajax/fetch_comments.php?recipe_id=${recipe_id}`)
    .then(res => res.text())
    .then(html => {
      document.querySelector("#comment .comments").innerHTML = html;
    })
    .catch(err => {
      console.error("Failed to update comments:", err);
    });
}
    
});
</script>
<?php include "includes/footer.php"; ?>