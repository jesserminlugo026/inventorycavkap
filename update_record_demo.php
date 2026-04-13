<?php
require_once 'dbconfig.php';

// Prepare UPDATE statement to modify the stock quantity
$sql = "UPDATE products SET stock_quantity = :new_stock WHERE id = :product_id";
$stmt = $pdo->prepare($sql);

// Execute the update, changing stock to 100 for product ID 1
$stmt->execute([
    'new_stock' => 100,
    'product_id' => 1
]);

echo "Product stock updated successfully.";
?>