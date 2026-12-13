<?php
require 'config.php';//запрашиваем обязательный файл настройки

$conn = getDB();//получаем объект БД
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {
    
    case 'GET':
        if ($id) {//запрос к БД
            $sql = "SELECT o.*, u.name AS user_name, u.email AS user_email 
                    FROM orders o 
                    JOIN users u ON o.user_id = u.id 
                    WHERE o.id = $id";
            $result = $conn->query($sql);//выполняем запрос
            $order = $result->fetch_assoc();//берём строку как массив
            if (!$order) sendError('Заказ не найден', 404);//заказ не найден - ошибка
            sendResponse($order);//возвращаем заказ клиенту
        } else {//если все заказы
            $sql = "SELECT o.*, u.name AS user_name 
                    FROM orders o 
                    JOIN users u ON o.user_id = u.id 
                    ORDER BY o.id";
            $result = $conn->query($sql);//выполняем запрос
            $orders = []//создаём массив
            while ($row = $result->fetch_assoc()) {//считываем построчно, пока можем
                $orders[] = $row;//добавляем строку в массим
            }
            sendResponse($orders);//возвращаем заказ клиенту
        }
        break;
    
    case 'POST':
        $data = getBody();//получаем массив данных
        if (empty($data['user_id']) || empty($data['product']) || empty($data['price'])) {//проверяем все ли поля есть
            sendError('Поля user_id, product и price обязательны');
        }
        $userId = (int)$data['user_id'];
        $product = $conn->real_escape_string($data['product']);
        $price = (float)$data['price'];
        $quantity = isset($data['quantity']) ? (int)$data['quantity'] : 1;
        
        $check = $conn->query("SELECT id FROM users WHERE id = $userId");//ищем пользователя
        if ($check->num_rows === 0) {
            sendError('Пользователь с таким user_id не найден', 404);
        }
        
        $sql = "INSERT INTO orders (user_id, product, price, quantity)
                VALUES ($userId, '$product', $price, $quantity)";//создаём заказ
        
        if ($conn->query($sql)) {//выполняем запрос
            $newId = $conn->insert_id;//считываем id
            $result = $conn->query("SELECT * FROM orders WHERE id = $newId");//выбираем текущий заказ по id
            sendResponse($result->fetch_assoc(), 201);//отправляем клиенту ответ
        } else {
            sendError('Ошибка создания: ' . $conn->error);//выводим ошибку
        }
        break;
    
    case 'PUT':
        if (!$id) sendError('Укажите id: ?id=1');
        $data = getBody();//получаем тело запроса в виде массива
        if (empty($data['user_id']) || empty($data['product']) || empty($data['price'])) {
            sendError('Поля user_id, product и price обязательны');
        }
        $userId = (int)$data['user_id'];
        $product = $conn->real_escape_string($data['product']);
        $price = (float)$data['price'];
        $quantity = isset($data['quantity']) ? (int)$data['quantity'] : 1;
        
        $sql = "UPDATE orders 
                SET user_id = $userId, product = '$product', price = $price, quantity = $quantity 
                WHERE id = $id";
        
        if ($conn->query($sql)) {
            $result = $conn->query("SELECT * FROM orders WHERE id = $id");//выполняем запрос
            $order = $result->fetch_assoc();//считываем строку
            if (!$order) sendError('Заказ не найден', 404);
            sendResponse($order);
        } else {
            sendError('Ошибка обновления: ' . $conn->error);
        }
        break;
    
    case 'DELETE':
        if (!$id) sendError('Укажите id: ?id=1');
        $conn->query("DELETE FROM orders WHERE id = $id");
        if ($conn->affected_rows > 0) {//если было удалено более 0 строк
            sendResponse(['message' => 'Заказ удалён', 'id' => $id]);
        } else {
            sendError('Заказ не найден', 404);
        }
        break;
    
    default:
        sendError('Метод не поддерживается', 405);
}
$conn->close();
?>