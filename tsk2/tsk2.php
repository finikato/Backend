<?php
include 'fun.php';

$input = isset($_GET['array']) ? $_GET['array'] : '5,3,8,1,9,2';
$arr = array_map('intval', explode(',', $input));//убираем запятые и из текста в числа
$sorted = selectionSort($arr);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Сортировка выбором</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Сортировка выбором</h1>
        <form>
            <input type="text" name="array" value="<?= htmlspecialchars($input) ?>">
            <button>Сортировать</button>
        </form>
        <p><b>Исходный:</b> <?= implode(', ', $arr) ?></p>
        <p><b>Отсортированный:</b> <?= implode(', ', $sorted) ?></p>
    </div>
</body>
</html>