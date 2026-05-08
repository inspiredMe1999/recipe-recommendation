<?php
include '../includes/autoload.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($q === '') {
    echo json_encode([]);
    exit;
}

$like = '%' . strtolower($q) . '%';
$sql = "SELECT name FROM ingredients WHERE LOWER(name) LIKE ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$ingredients = [];
while ($row = mysqli_fetch_assoc($result)) {
    $ingredients[] = strtolower($row['name']);
}

echo json_encode($ingredients);
?>