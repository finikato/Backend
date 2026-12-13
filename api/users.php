<?php
require 'config.php';

$conn = getDB();
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {
    
    case 'GET':
        if ($id) {
            $result = $conn->query("SELECT * FROM users WHERE id = $id");
            $user = $result->fetch_assoc();
            if (!$user) sendError('Пользователь не найден', 404);
            
            $orders = $conn->query("SELECT * FROM orders WHERE user_id = $id");
            $user['orders'] = [];
            while ($row = $orders->fetch_assoc()) {
                $user['orders'][] = $row;
            }
            sendResponse($user);
        } else {
            $result = $conn->query("SELECT * FROM users ORDER BY id");
            $users = [];
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            sendResponse($users);
        }
        break;
    
    case 'POST':
        $data = getBody();
        if (empty($data['name']) || empty($data['email'])) {
            sendError('Поля name и email обязательны');
        }
        $name = $conn->real_escape_string($data['name']);
        $email = $conn->real_escape_string($data['email']);
        $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";
        
        if ($conn->query($sql)) {
            $newId = $conn->insert_id;
            $result = $conn->query("SELECT * FROM users WHERE id = $newId");
            sendResponse($result->fetch_assoc(), 201);
        } else {
            sendError('Ошибка создания: ' . $conn->error);
        }
        break;
    
    case 'PUT':
        if (!$id) sendError('Укажите id: ?id=1');
        $data = getBody();
        if (empty($data['name']) || empty($data['email'])) {
            sendError('Поля name и email обязательны');
        }
        $name = $conn->real_escape_string($data['name']);
        $email = $conn->real_escape_string($data['email']);
        $sql = "UPDATE users SET name = '$name', email = '$email' WHERE id = $id";
        
        if ($conn->query($sql)) {
            $result = $conn->query("SELECT * FROM users WHERE id = $id");
            $user = $result->fetch_assoc();
            if (!$user) sendError('Пользователь не найден', 404);
            sendResponse($user);
        } else {
            sendError('Ошибка обновления: ' . $conn->error);
        }
        break;
    
    case 'DELETE':
        if (!$id) sendError('Укажите id: ?id=1');
        $conn->query("DELETE FROM users WHERE id = $id");
        if ($conn->affected_rows > 0) {
            sendResponse(['message' => 'Пользователь удалён', 'id' => $id]);
        } else {
            sendError('Пользователь не найден', 404);
        }
        break;
    
    default:
        sendError('Метод не поддерживается', 405);
}

$conn->close();
?>