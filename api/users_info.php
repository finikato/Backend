<?php
require 'config.php';
header('Content-Type: text/html; charset=utf-8');

$conn = getDB();

$result = $conn->query("SELECT * FROM users ORDER BY id");

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

$conn->close();

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Пользователи</title>
    <style>
        body { 
            font-family: Arial;
             max-width: 900px;
              margin: 30px auto;
               padding: 20px;
                background: #f5f5f5;}
        h1 { 
            color: #333; }
        .card { 
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { 
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px; }
        th { 
            background: #667eea;
            color: white; }
        tr:hover { 
            background: #f9f9f9; }
        .loading { 
            color: #888; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Пользователи</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Email</th>
            </tr>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= $user['name']?></td>
                    <td><?= $user['email'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>