<?php
include "../includes/autoload.php";

if (!isset($_GET['recipe_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Recipe ID is required.']);
    exit;
}

$recipe_id = (int) $_GET['recipe_id'];

// Fetch all ratings for the recipe
$sql = "SELECT rating FROM reviews WHERE recipe_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $recipe_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$ratings = [];
$totalRatings = 0;
$starCount = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

while ($row = mysqli_fetch_assoc($result)) {
    $rating = (int) $row['rating'];
    if ($rating >= 1 && $rating <= 5) {
        $ratings[] = $rating;
        $starCount[$rating]++;
        $totalRatings++;
    }
}

$average = $totalRatings ? round(array_sum($ratings) / $totalRatings, 1) : 0.0;

// Convert starCount to percent for bar widths
$percentages = [];
foreach ($starCount as $star => $count) {
    $percentages[$star] = $totalRatings > 0 ? round(($count / $totalRatings) * 100) : 0;
}

// Respond with JSON
echo json_encode([
    'status' => 'success',
    'average' => $average,
    'total' => $totalRatings,
    'counts' => $starCount,
    'percentages' => $percentages
]);