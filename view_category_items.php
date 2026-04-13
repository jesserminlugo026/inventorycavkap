<?php
require_once 'dbconfig.php';

// Joining 3 tables but filtering only for a specific category (Snapback = 1)
$sql = "SELECT products.cap_name, categories.category_name, order_items.quantity
        FROM order_items
        JOIN products ON order_items.product_id = products.id
        JOIN categories ON products.category_id = categories.id
        WHERE categories.id = :category_id";

$stmt = $pdo->prepare($sql);
// Execute with the filtering condition
$stmt->execute(['category_id' => 1]);
$filteredResults = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($filteredResults);
echo "</pre>";
?>