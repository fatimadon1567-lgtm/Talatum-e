<?php
// Admin Products Management PHP Script
echo "<h1>Product Management</h1>";
echo "<p>Manage products here. This section uses PHP for backend logic.</p>";

// Example: List products (simulated)
$products = [
    ['id' => 1, 'name' => 'Product A', 'price' => 100],
    ['id' => 2, 'name' => 'Product B', 'price' => 200],
];

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Name</th><th>Price</th></tr>";
foreach ($products as $product) {
    echo "<tr><td>{$product['id']}</td><td>{$product['name']}</td><td>{$product['price']}</td></tr>";
}
echo "</table>";
?>