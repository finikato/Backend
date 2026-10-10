<?php
require 'config.php';

$conn = getDB();

$users = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc();
$orders = $conn->query("SELECT COUNT(*) AS count FROM orders")->fetch_assoc();
$total = $conn->query("SELECT SUM(price * quantity) AS total FROM orders")->fetch_assoc();
$avg = $conn->query("SELECT AVG(price) AS avg FROM orders")->fetch_assoc();

sendResponse([
    'users_count' => (int)$users['count'],
    'orders_count' => (int)$orders['count'],
    'total_sum' => (float)($total['total'] ?? 0),
    'avg_price' => (float)($avg['avg'] ?? 0)
]);

$conn->close();
?>