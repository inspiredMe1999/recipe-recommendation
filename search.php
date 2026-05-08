<?php
include "includes/autoload.php";
include "includes/header.php";

/*if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    $search = trim($_GET['query']);
    $searchTerms = array_filter(array_map('trim', explode(',', $search)));

    // Sanitize each search term
    $safeTerms = array_map(function ($term) use ($conn) {
        return mysqli_real_escape_string($conn, $term);
    }, $searchTerms);

    // Build dynamic WHERE clause
    $whereParts = [];

    foreach ($safeTerms as $term) {
        $like = "'%$term%'";
        $whereParts[] = "(r.name LIKE $like OR c.name LIKE $like OR i.name LIKE $like)";
    }

    $whereClause = implode(" OR ", $whereParts);

    $sql = "
        SELECT DISTINCT r.recipe_id, r.name, r.description, r.image_path, r.created_at, c.name AS category,
            IFNULL(AVG(rv.rating), 0) AS average_rating,
            COUNT(DISTINCT rv.review_id) AS review_count
        FROM recipes r
        LEFT JOIN categories c ON r.category_id = c.category_id
        LEFT JOIN recipe_ingredients ri ON r.recipe_id = ri.recipe_id
        LEFT JOIN ingredients i ON ri.ingredient_id = i.ingredient_id
        LEFT JOIN reviews rv ON r.recipe_id = rv.recipe_id
        WHERE $whereClause
        GROUP BY r.recipe_id
    ";*/
    
    /*if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    $search = trim($_GET['query']);
    $searchTerms = array_filter(array_map('trim', explode(',', $search)));

    $terms = array_map(function($term) use ($conn) {
        return strtolower(mysqli_real_escape_string($conn, $term));
    }, $searchTerms);

    // Create placeholders for exact match or strong partial match
    $ingredientFilter = "'" . implode("','", $terms) . "'";
    $nameLikeFilter = implode(" OR ", array_map(function($t) {
        return "LOWER(r.name) LIKE '%$t%'";
    }, $terms));

    $sql = "
        SELECT DISTINCT r.recipe_id, r.name, r.description, r.image_path, r.created_at, c.name AS category,
            IFNULL(AVG(rv.rating), 0) AS average_rating,
            COUNT(DISTINCT rv.review_id) AS review_count
        FROM recipes r
        LEFT JOIN categories c ON r.category_id = c.category_id
        LEFT JOIN recipe_ingredients ri ON r.recipe_id = ri.recipe_id
        LEFT JOIN ingredients i ON ri.ingredient_id = i.ingredient_id
        LEFT JOIN reviews rv ON r.recipe_id = rv.recipe_id
        WHERE 
            LOWER(i.name) IN ($ingredientFilter)
            OR ($nameLikeFilter)
        GROUP BY r.recipe_id
    ";
    
    if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    $search = trim($_GET['query']);
    $searchTerms = array_filter(array_map('trim', explode(',', $search)));

    $terms = array_map(function($term) use ($conn) {
        return strtolower(mysqli_real_escape_string($conn, $term));
    }, $searchTerms);

    if (empty($terms)) {
        echo "No search terms provided.";
        exit;
    }

    $termCount = count($terms);
    $minMatchCount = ($termCount <= 3) ? $termCount : $termCount - 1;

    // Build CASE WHEN blocks for partial matching
    $caseConditions = [];
    foreach ($terms as $term) {
        $like = "%$term%";
        $caseConditions[] = "WHEN LOWER(i.name) LIKE '$like' THEN i.name";
    }
    $caseSQL = implode(" ", $caseConditions);

    $sql = "
        SELECT r.recipe_id, r.name, r.description, r.image_path, r.created_at, c.name AS category,
               IFNULL(AVG(rv.rating), 0) AS average_rating,
               COUNT(DISTINCT rv.review_id) AS review_count,
               COUNT(DISTINCT CASE $caseSQL END) AS matched_ingredients
        FROM recipes r
        JOIN recipe_ingredients ri ON r.recipe_id = ri.recipe_id
        JOIN ingredients i ON ri.ingredient_id = i.ingredient_id
        LEFT JOIN categories c ON r.category_id = c.category_id
        LEFT JOIN reviews rv ON r.recipe_id = rv.recipe_id
        GROUP BY r.recipe_id
        HAVING matched_ingredients >= $minMatchCount
    ";
    
    $recipeIDs = []; // collect matched recipe_ids
$results = [];

$query = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($query)) {
    $recipeIDs[] = $row['recipe_id'];
    $results[] = $row;
}

$recipeIngredients = [];

if (!empty($recipeIDs)) {
    $ids = implode(',', $recipeIDs);

    $ingredientQuery = mysqli_query($conn, "
        SELECT ri.recipe_id, LOWER(i.name) AS ingredient
        FROM recipe_ingredients ri
        JOIN ingredients i ON ri.ingredient_id = i.ingredient_id
        WHERE ri.recipe_id IN ($ids)
    ");

    if ($ingredientQuery) {
        while ($row = mysqli_fetch_assoc($ingredientQuery)) {
            $recipeIngredients[$row['recipe_id']][] = $row['ingredient'];
        }
    } else {
        // Optional: Log the error if needed
        error_log("SQL Error: " . mysqli_error($conn));
    }
}*/

if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    $search = trim($_GET['query']);
    $searchTerms = array_filter(array_map('trim', explode(',', $search)));

    $terms = array_map(function($term) use ($conn) {
        return strtolower(mysqli_real_escape_string($conn, $term));
    }, $searchTerms);

    if (empty($terms)) {
        echo "No search terms provided.";
        exit;
    }

    $termCount = count($terms);
    $minMatchCount = ($termCount <= 3) ? $termCount : $termCount - 1;

    // Build CASE WHEN blocks for fuzzy ingredient match
    $caseConditions = [];
    $nameLikeConditions = [];
    foreach ($terms as $term) {
        $like = "%$term%";
        $caseConditions[] = "WHEN LOWER(i.name) LIKE '$like' THEN i.name";
        $nameLikeConditions[] = "LOWER(r.name) LIKE '$like'";
    }

    $caseSQL = implode(" ", $caseConditions);
    $nameFilterSQL = implode(" OR ", $nameLikeConditions);

    $sql = "
        SELECT r.recipe_id, r.name, r.description, r.image_path, r.created_at, c.name AS category,
               IFNULL(AVG(rv.rating), 0) AS average_rating,
               COUNT(DISTINCT rv.review_id) AS review_count,
               COUNT(DISTINCT CASE $caseSQL END) AS matched_ingredients
        FROM recipes r
        JOIN recipe_ingredients ri ON r.recipe_id = ri.recipe_id
        JOIN ingredients i ON ri.ingredient_id = i.ingredient_id
        LEFT JOIN categories c ON r.category_id = c.category_id
        LEFT JOIN reviews rv ON r.recipe_id = rv.recipe_id
        GROUP BY r.recipe_id
        HAVING matched_ingredients >= $minMatchCount OR ($nameFilterSQL)
    ";
    
    /*$recipeIDs = []; // collect matched recipe_ids
$results = [];

$query = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($query)) {
    $recipeIDs[] = $row['recipe_id'];
    $results[] = $row;
}

$recipeIngredients = [];

if (!empty($recipeIDs)) {
    $ids = implode(',', $recipeIDs);

    $ingredientQuery = mysqli_query($conn, "
        SELECT ri.recipe_id, LOWER(i.name) AS ingredient
        FROM recipe_ingredients ri
        JOIN ingredients i ON ri.ingredient_id = i.ingredient_id
        WHERE ri.recipe_id IN ($ids)
    ");

    if ($ingredientQuery) {
        while ($row = mysqli_fetch_assoc($ingredientQuery)) {
            $recipeIngredients[$row['recipe_id']][] = $row['ingredient'];
        }
    } else {
        // Optional: Log the error if needed
        error_log("SQL Error: " . mysqli_error($conn));
    }
}*/

$recipeIDs = [];
$results = [];

$query = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($query)) {
    $recipeIDs[] = $row['recipe_id'];
    $results[] = $row;
}

$recipeIngredients = [];

if (!empty($recipeIDs)) {
    $ids = implode(',', $recipeIDs);

    $ingredientQuery = mysqli_query($conn, "
        SELECT ri.recipe_id, LOWER(i.name) AS ingredient
        FROM recipe_ingredients ri
        JOIN ingredients i ON ri.ingredient_id = i.ingredient_id
        WHERE ri.recipe_id IN ($ids)
    ");

    if ($ingredientQuery) {
        while ($row = mysqli_fetch_assoc($ingredientQuery)) {
            $recipeIngredients[$row['recipe_id']][] = $row['ingredient'];
        }
    } else {
        error_log("SQL Error: " . mysqli_error($conn));
    }
}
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
        <?php
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            echo "<p style='padding-bottom:2rem'>Search Results for: <em>" . htmlspecialchars($search) . "</em></p>";
            ?>
    <div class="popular-recipes">
            <?php
        while ($row = mysqli_fetch_assoc($result)) {
            $image = htmlspecialchars($row['image_path']);
            $name = htmlspecialchars($row['name']);
            $description = htmlspecialchars($row['description']);
            $category = htmlspecialchars($row['category']);
            $rating = round($row['average_rating']);
            $comments = $row['review_count'];
            $date = date('F j, Y', strtotime($row['created_at']));
            
            $recipe_id = $row["recipe_id"];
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

            <!-- CARD TEMPLATE -->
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
                        <span class="comments"><i class="fas fa-commenting"></i> <?= $comments ?> review<?= $comments == 1 ? '' : 's' ?></span>
                    </div>
                </div>
            </div>

            <?php
        }
    } else {
        echo "
        <div class='no-recipe'>
            <div>
                <img src='uploads/img/no-recipe2.png'>
            </div>
        <p>No recipes found for: <em>" . htmlspecialchars($search) . "</em></p></div>";
    }
} else {
    echo "<p>Please enter a search term.</p>";
}
?>
</div>

<h3 style="margin:2rem 0;text-align:center;color:var(--theme)"> Matched Ingredients</h5>
<?php
            $searchTerms = array_map('strtolower', $searchTerms);

if (!empty($results)) {
    foreach ($results as $recipe) {
        echo "<div class='recipe-block'>";
        echo "<h3>" . htmlspecialchars($recipe['name']) . "</h3>";

        // ✅ Only show match count if ingredients were matched
        if (!empty($recipe['matched_ingredients']) && $recipe['matched_ingredients'] > 0) {
            echo "<small>Matched " . $recipe['matched_ingredients'] . " of $termCount ingredients</small>";
        }

        echo "<ul>";
        if (isset($recipeIngredients[$recipe['recipe_id']])) {
            foreach ($recipeIngredients[$recipe['recipe_id']] as $ing) {
                $highlight = '';
                foreach ($searchTerms as $term) {
                    if (strpos($ing, $term) !== false) {
                        $highlight = ' style="color: green; font-weight: bold;"';
                        break;
                    }
                }
                echo "<li$highlight>" . htmlspecialchars($ing) . "</li>";
            }
        } else {
            echo "<li style='color:#999'>No ingredients found</li>";
        }
        echo "</ul>";
        echo "</div>";
    }
} else {
    echo "<p style='text-align:center;color:gray'>No recipes matched your search.</p>";
}
        ?>
</section>
<?php

include "includes/footer.php";
?>