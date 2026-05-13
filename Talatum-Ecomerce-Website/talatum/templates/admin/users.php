<?php
// Admin Users Management PHP Script
echo "<h1>User Management</h1>";
echo "<p>Manage users here. PHP handles user data processing.</p>";

// Example: List users (simulated)
$users = [
    ['id' => 1, 'name' => 'User A', 'email' => 'usera@example.com'],
    ['id' => 2, 'name' => 'User B', 'email' => 'userb@example.com'],
];

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>";
foreach ($users as $user) {
    echo "<tr><td>{$user['id']}</td><td>{$user['name']}</td><td>{$user['email']}</td></tr>";
}
echo "</table>";
?>