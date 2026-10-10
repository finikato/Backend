<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Практика 2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Практика 2</h1>

    <div class="card">
        <h2>Users</h2>
        <ul>
            <li>
                <span class="method get">GET</span>/api/users.php - все пользователи
            </li>
            <li>
                <span class="method get">GET</span>/api/users.php?id=1 - один пользователь
            </li>
            <li>
                <span class="method post">POST</span>/api/users.php - создать
            </li>
            <li>
                <span class="method put">PUT</span>/api/users.php?id=1 - обновить
            </li>
            <li>
                <span class="method delete">DELETE</span>/api/users.php?id=1 - удалить
            </li>
        </ul>
    </div>

    <div class="card">
        <h2>Orders</h2>
        <ul>
            <li>
                <span class="method get">GET</span>/api/orders.php - все заказы
            </li>
            <li>
                <span class="method get">GET</span>/api/orders.php?id=1 - один заказ
            </li>
            <li>
                <span class="method post">POST</span>/api/orders.php - создать
            </li>
            <li>
                <span class="method put">PUT</span>/api/orders.php?id=1 - обновить
            </li>
            <li>
                <span class="method delete">DELETE</span>/api/orders.php?id=1 - удалить
            </li>
        </ul>
    </div>
    </div>
</body>
</html>