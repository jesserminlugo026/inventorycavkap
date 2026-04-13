<?php
require_once 'dbconfig.php';

// Prepare DELETE statement to remove a product
$sql = "DELETE FROM products WHERE id = :product_id";
$stmt = $pdo->prepare($sql);

// Execute the deletion for product ID 4
$stmt->execute(['product_id' => 4]);

echo "Product deleted successfully.";
?>