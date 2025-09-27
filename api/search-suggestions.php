<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

// Get the search query from GET parameter
$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($query)) {
    echo json_encode([]);
    exit;
}

// Prepare the search query with LIKE for partial matches
$searchQuery = "%{$query}%";
$sql = "SELECT id, make, model, year, price 
        FROM cars 
        WHERE status = 'available' 
        AND (make LIKE ? OR model LIKE ? OR CONCAT(make, ' ', model) LIKE ?)
        ORDER BY make ASC, model ASC
        LIMIT 5";

$stmt = $pdo->prepare($sql);
$stmt->execute([$searchQuery, $searchQuery, $searchQuery]);
$suggestions = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $suggestions[] = [
        'id' => $row['id'],
        'text' => htmlspecialchars($row['make'] . ' ' . $row['model'] . ' (' . $row['year'] . ') - $' . number_format($row['price'], 2))
    ];
}
echo json_encode($suggestions);
?> 