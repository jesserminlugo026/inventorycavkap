<?php
require_once 'dbconfig.php';

// Prepare INSERT statement with placeholders for a new cap design
$sql = "INSERT INTO products (category_id, cap_name, price, stock_quantity) 
        VALUES (:cat_id, :name, :price, :stock)";

$stmt = $pdo->prepare($sql);

// Execute the statement with an array of values
$stmt->execute([
    'cat_id' => 1, 
    'name' => 'Limited Edition CAVKAP Snapback', 
    'price' => 35.00, 
    'stock' => 15
]);

echo "New product inserted successfully.";
?>