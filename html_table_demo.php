<?php
require_once 'dbconfig.php';

// Fetch all caps from the inventory
$stmt = $pdo->prepare("SELECT cap_name, price, stock_quantity FROM products");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Cap Name</th>
            <th>Price ($)</th>
            <th>Stock Available</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['cap_name']); ?></td>
                <td><?php echo htmlspecialchars($row['price']); ?></td>
                <td><?php echo htmlspecialchars($row['stock_quantity']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>