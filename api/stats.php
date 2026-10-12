<?php
require 'config.php';
header('Content-Type: text/html; charset=utf-8');

$conn = getDB();

$users = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc();
$orders = $conn->query("SELECT COUNT(*) AS count FROM orders")->fetch_assoc();
$total = $conn->query("SELECT SUM(price * quantity) AS total FROM orders")->fetch_assoc();
$avg = $conn->query("SELECT AVG(price) AS avg FROM orders")->fetch_assoc();

$conn->close();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Статистика</title>
    <style>
        body { 
            font-family: Arial;
             max-width: 800px; 
             margin: 30px auto; 
             padding: 20px; 
             background: #f5f5f5; }
        h1 { 
            color: #333;}
        .card { 
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .stat { 
            display: inline-block;
             width: 45%; margin: 10px; 
             padding: 20px; background: #f8f9fa; 
             border-radius: 10px; }
        .stat-label { 
            color: #888; 
            font-size: 14px; }
        .stat-value { 
            font-size: 32px; 
            color: #667eea; 
            font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Статистика</h1>
        <div class="stat">
            <div class="stat-value"><?= (int)$users['count'] ?></div>
            <div class="stat-label">Пользователей</div>
        </div>
        <div class="stat">
            <div class="stat-value"><?= (int)$orders['count'] ?></div>
            <div class="stat-label">Заказов</div>
        </div>
        <div class="stat">
            <div class="stat-value"><?= (float)($total['total'] ?? 0) ?> рублей</div>
            <div class="stat-label">Общая сумма</div>
        </div>
        <div class="stat">
            <div class="stat-value"><?= (float)($avg['avg'] ?? 0) ?> руьлей</div>
            <div class="stat-label">Средний чек</div>
        </div>
    </div>
</body>
</html>