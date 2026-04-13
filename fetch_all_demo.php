<?php
require_once 'dbconfig.php';

// Prepare the SQL statement to select a single specific user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");

// Bind the parameter to prevent SQL injection
$stmt->execute(['id' => 1]);

// Fetch only the first row matching the query
$singleUser = $stmt->fetch(PDO::FETCH_ASSOC);

// Display the single record
echo "<pre>";
print_r($singleUser);
echo "</pre>";
?>