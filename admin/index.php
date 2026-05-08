<?php
    include "header.php";
    
// 🔸 Top Rated Recipes
$topRated = mysqli_query($conn, "
  SELECT r.name, ROUND(AVG(rv.rating), 2) AS avg_rating
  FROM reviews rv
  JOIN recipes r ON rv.recipe_id = r.recipe_id
  GROUP BY r.recipe_id
  ORDER BY avg_rating DESC
  LIMIT 10
");
$topRatedLabels = $topRatedData = [];
while ($row = mysqli_fetch_assoc($topRated)) {
  $topRatedLabels[] = $row['name'];
  $topRatedData[] = $row['avg_rating'];
}

// 🔸 Recipes by Diet Type
$diet = mysqli_query($conn, "
  SELECT diet_type, COUNT(*) AS count
  FROM recipes
  GROUP BY diet_type
");
$dietLabels = $dietData = [];
while ($row = mysqli_fetch_assoc($diet)) {
  $dietLabels[] = ucfirst($row['diet_type']);
  $dietData[] = $row['count'];
}

// 🔸 Most Favorited Recipes
$favorites = mysqli_query($conn, "
  SELECT r.name, COUNT(f.id) AS fav_count
  FROM user_favorites f
  JOIN recipes r ON f.recipe_id = r.recipe_id
  GROUP BY f.recipe_id
  ORDER BY fav_count DESC
  LIMIT 10
");
$favLabels = $favData = [];
while ($row = mysqli_fetch_assoc($favorites)) {
  $favLabels[] = $row['name'];
  $favData[] = $row['fav_count'];
}

// 🔸 Reviews per Recipe
$reviews = mysqli_query($conn, "
  SELECT r.name, COUNT(rv.review_id) AS review_count
  FROM reviews rv
  JOIN recipes r ON rv.recipe_id = r.recipe_id
  GROUP BY rv.recipe_id
  ORDER BY review_count DESC
  LIMIT 10
");
$reviewLabels = $reviewData = [];
while ($row = mysqli_fetch_assoc($reviews)) {
  $reviewLabels[] = $row['name'];
  $reviewData[] = $row['review_count'];
}

// 🔸 Most Common Ingredients
$ingredients = mysqli_query($conn, "
  SELECT i.name, COUNT(*) AS use_count
  FROM recipe_ingredients ri
  JOIN ingredients i ON ri.ingredient_id = i.ingredient_id
  GROUP BY i.ingredient_id
  ORDER BY use_count DESC
  LIMIT 10
");
$ingLabels = $ingData = [];
while ($row = mysqli_fetch_assoc($ingredients)) {
  $ingLabels[] = $row['name'];
  $ingData[] = $row['use_count'];
}

$categoryStats = mysqli_query($conn, "
  SELECT c.name AS category_name, COUNT(r.recipe_id) AS recipe_count
  FROM categories c
  LEFT JOIN recipes r ON c.category_id = r.category_id
  GROUP BY c.category_id
");
$catLabels = $catCounts = [];
while ($row = mysqli_fetch_assoc($categoryStats)) {
  $catLabels[] = $row['category_name'];
  $catCounts[] = $row['recipe_count'];
}


// Recipes
$totalRecipes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM recipes"))['total'];

// Categories
$totalCategories = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories"))['total'];

// Reviews
$totalReviews = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM reviews"))['total'];

// Ingredients
$totalIngredients = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM ingredients"))['total'];

// Users
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];

// Totals
$totalFavorites = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM user_favorites"))['total'];
$preferencesSet = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) AS total FROM user_preferences"))['total'];
$ratedRecipes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT recipe_id) AS total FROM reviews"))['total'];
$unratedRecipes = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total FROM recipes 
    WHERE recipe_id NOT IN (SELECT DISTINCT recipe_id FROM reviews)
"))['total'];

// Rated recipes
$ratedRecipesList = mysqli_query($conn, "
    SELECT r.recipe_id, r.name, ROUND(AVG(rv.rating), 2) AS avg_rating
    FROM reviews rv
    JOIN recipes r ON rv.recipe_id = r.recipe_id
    GROUP BY r.recipe_id
    ORDER BY avg_rating DESC
");

// Unrated recipes
$unratedRecipesList = mysqli_query($conn, "
    SELECT recipe_id, name FROM recipes
    WHERE recipe_id NOT IN (SELECT DISTINCT recipe_id FROM reviews)
");

?>
<style>
    .statistics {
        display:flex;
        flex-wrap:wrap;
    }
    .statistics canvas {
        margin:1rem auto;
        max-width:30rem;
        max-height:20rem
    }
</style>
        <main>
            
            <div class="page-header">
                <h1>Dashboard</h1>
                <small>Home / Dashboard</small>
            </div>
            
            <div class="page-content">
            
                <div class="analytics">

                    <div class="card">
                        <div class="card-head">
                            <h2><?= $totalRecipes; ?></h2>
                            <span class="las la-utensils"></span>
                        </div>
                        <div class="card-progress">
                            <small>Total Recipes</small>
                            <div class="card-indicator">
                                <div class="indicator one" style="width: 60%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-head">
                            <h2><?= $totalCategories; ?></h2>
                            <span class="las la-list"></span>
                        </div>
                        <div class="card-progress">
                            <small>Total Categories</small>
                            <div class="card-indicator">
                                <div class="indicator two" style="width: 60%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-head">
                            <h2><?= $totalReviews; ?></h2>
                            <span class="las la-star"></span>
                        </div>
                        <div class="card-progress">
                            <small>Total Reviews</small>
                            <div class="card-indicator">
                                <div class="indicator three" style="width: 80%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-head">
                            <h2><?= $totalIngredients; ?></h2>
                            <span class="las la-carrot"></span>
                        </div>
                        <div class="card-progress">
                            <small>Total Ingredients</small>
                            <div class="card-indicator">
                                <div class="indicator four" style="width: 80%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-head">
                            <h2><?= $totalUsers; ?></h2>
                            <span class="las la-users"></span>
                        </div>
                        <div class="card-progress">
                            <small>Total Users</small>
                            <div class="card-indicator">
                                <div class="indicator one" style="width: 80%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
  <div class="card-head">
    <h2><?= $totalFavorites ?></h2>
    <span class="las la-heart"></span>
  </div>
  <div class="card-progress">
    <small>Total Favorites</small>
    <div class="card-indicator">
      <div class="indicator two" style="width: 80%"></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-head">
    <h2><?= $preferencesSet ?></h2>
    <span class="las la-sliders-h"></span>
  </div>
  <div class="card-progress">
    <small>Preferences Set</small>
    <div class="card-indicator">
      <div class="indicator three" style="width: 80%"></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-head">
    <h2><?= $ratedRecipes ?></h2>
    <span class="fas fa-star-of-life"></span>
  </div>
  <div class="card-progress">
    <small>Rated Recipes</small>
    <div class="card-indicator">
      <div class="indicator four" style="width: 80%"></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-head">
    <h2><?= $unratedRecipes ?></h2>
    <span class="las la-eye-slash"></span>
  </div>
  <div class="card-progress">
    <small>Unrated Recipes</small>
    <div class="card-indicator">
      <div class="indicator one" style="width: 80%"></div>
    </div>
  </div>
</div>

                    <!-- <div class="card">
                        <div class="card-head">
                            <h2></h2>
                            <span class="las la-money-bill"></span>
                        </div>
                        <div class="card-progress">
                            <small>Total Payment Completed</small>
                            <div class="card-indicator">
                                <div class="indicator two" style="width: 65%"></div>
                            </div>
                        </div>
                    </div> -->
                    
                    <!-- <div class="card">
                        <div class="card-head">
                            <h2></h2>
                            <span class="las la-money-bill"></span>
                        </div>
                        <div class="card-progress">
                            <small>Total Outstanding Balance</small>
                            <div class="card-indicator">
                                <div class="indicator three" style="width: 65%"></div>
                            </div>
                        </div>
                    </div> -->

                    <!-- <div class="card">
                        <div class="card-head">
                            <h2></h2>
                            <span class="las la-users"></span>
                        </div>
                        <div class="card-progress">
                            <small>Total Users</small>
                            <div class="card-indicator">
                                <div class="indicator four" style="width: 90%"></div>
                            </div>
                        </div>
                    </div> -->

                </div>

                <div class="page-header">
                <h1>Statistics</h1>
            </div>
              <div class="statistics" style="background:#fff;">
                  <canvas id="favChart"></canvas>
                <canvas id="topRatedChart"></canvas>
                <canvas id="dietChart"></canvas>
                <canvas id="ingredientChart"></canvas>
                <canvas id="reviewChart"></canvas>
                <canvas id="categoryChart"></canvas>
              </div>  
            </div>
            
        </main>
        
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
<script>
const ctxFav = document.getElementById('favChart').getContext('2d');
new Chart(ctxFav, {
    type: 'bar',
    data: {
        labels: <?= json_encode($favLabels) ?>,
        datasets: [{
            label: 'Favorites',
            data: <?= json_encode($favData) ?>,
            backgroundColor: '#f43f5e',
            borderColor: '#ffffff',
            borderWidth: 2,
            borderRadius: 6
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: {
            legend: { display: false },
            title: {
                display: true,
                text: 'Most Favorited Recipes'
            }
        },
        scales: {
            x: { beginAtZero: true }
        }
    }
});


const ctxTop = document.getElementById('topRatedChart').getContext('2d');
new Chart(ctxTop, {
    type: 'bar',
    data: {
        labels: <?= json_encode($topRatedLabels) ?>,
        datasets: [{
            label: 'Average Rating',
            data: <?= json_encode($topRatedData) ?>,
            backgroundColor: '#3b82f6',
            borderColor: '#ffffff',
            borderWidth: 2,
            borderRadius: 6
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: {
            legend: { display: false },
            title: {
                display: true,
                text: 'Top Rated Recipes'
            }
        },
        scales: {
            x: { beginAtZero: true, max: 5 }
        }
    }
});


const ctxDiet = document.getElementById('dietChart').getContext('2d');
new Chart(ctxDiet, {
    type: 'pie',
    data: {
        labels: <?= json_encode($dietLabels) ?>,
        datasets: [{
            data: <?= json_encode($dietData) ?>,
            backgroundColor: ['#10b981', '#f59e0b', '#6366f1'],
            borderColor: ['#ffffff'],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' },
            title: {
                display: true,
                text: 'Recipes by Diet Type'
            }
        }
    }
});


const ctxIng = document.getElementById('ingredientChart').getContext('2d');
new Chart(ctxIng, {
    type: 'bar',
    data: {
        labels: <?= json_encode($ingLabels) ?>,
        datasets: [{
            label: 'Ingredient Usage',
            data: <?= json_encode($ingData) ?>,
            backgroundColor: '#a855f7',
            borderColor: '#ffffff',
            borderWidth: 2,
            borderRadius: 6
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: {
            legend: { display: false },
            title: {
                display: true,
                text: 'Most Common Ingredients'
            }
        },
        scales: {
            x: { beginAtZero: true }
        }
    }
});


const ctxReview = document.getElementById('reviewChart').getContext('2d');
new Chart(ctxReview, {
    type: 'bar',
    data: {
        labels: <?= json_encode($reviewLabels) ?>,
        datasets: [{
            label: 'Reviews',
            data: <?= json_encode($reviewData) ?>,
            backgroundColor: '#22c55e',
            borderColor: '#ffffff',
            borderWidth: 2,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            title: {
                display: true,
                text: 'Reviews per Recipe'
            }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

const ctxCat = document.getElementById('categoryChart').getContext('2d');
new Chart(ctxCat, {
  type: 'pie',
  data: {
    labels: <?= json_encode($catLabels) ?>,
    datasets: [{
      data: <?= json_encode($catCounts) ?>,
      backgroundColor: ['#3b82f6', '#f43f5e', '#10b981', '#f59e0b', '#6366f1', '#14b8a6'],
      borderColor: '#ffffff',
      borderWidth: 2
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { position: 'bottom' },
      title: {
        display: true,
        text: 'Recipes by Category'
      }
    }
  }
});
</script>
</body>
</html>