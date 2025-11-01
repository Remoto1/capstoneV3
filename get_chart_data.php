<?php
include 'db.php';

$type = $_GET['type'] ?? '';

if ($type === 'bar') {
  // Bar chart: Total stock per category
  $query = "SELECT category, SUM(stock) AS total_stock FROM products GROUP BY category";
} elseif ($type === 'pie') {
  // Pie chart: Stock per item (top 5)
  $query = "SELECT item_name, stock FROM products ORDER BY stock DESC LIMIT 5";
} else {
  echo json_encode(['labels' => [], 'values' => []]);
  exit;
}

$result = $conn->query($query);
$labels = [];
$values = [];

while ($row = $result->fetch_assoc()) {
  $labels[] = $row[array_key_first($row)];
  $values[] = $row['total_stock'] ?? $row['stock'];
}

echo json_encode(['labels' => $labels, 'values' => $values]);
?>
