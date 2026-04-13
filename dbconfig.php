<?php
// Database configuration variables
$host = 'localhost';
$dbname = 'cavkap_db';
$username = 'root'; // Default XAMPP/WAMP username
$password = '';     // Default XAMPP/WAMP password

try {
    // Establish PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Set PDO error mode to exception to handle errors properly
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Optional: Echo success message for testing
    // echo "Connected to CAVKAP database successfully.";
} catch(PDOException $e) {
    // Catch and display any connection errors
    die("ERROR: Could not connect. " . $e->getMessage());
}
?>