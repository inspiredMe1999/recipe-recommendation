<?php
require '../includes/autoload.php';

$q = strtolower(trim($_GET['q'] ?? ''));
if ($q === '') {
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare("SELECT name FROM ingredients WHERE LOWER(name) LIKE CONCAT('%', ?, '%') LIMIT 10");
$stmt->bind_param("s", $q);
$stmt->execute();
$result = $stmt->get_result();

$suggestions = [];
while ($row = $result->fetch_assoc()) {
    $suggestions[] = $row['name'];
}
echo json_encode($suggestions);
?>