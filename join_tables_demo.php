<?php
require_once 'dbconfig.php';

// Query joining Orders, Users, and Order Items tables
$sql = "SELECT orders.id AS OrderID, users.first_name, users.last_name, order_items.subtotal 
        FROM orders
        JOIN users ON orders.user_id = users.id
        JOIN order_items ON orders.id = order_items.order_id";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($results);
echo "</pre>";
?>