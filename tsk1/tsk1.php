<?php
include 'func1.php';

$num = isset($_GET['num']) ? (int)$_GET['num'] : 0;
$num = max(0, min(7, $num));

list($shape, $color, $size) = get_par($num);
$shapeTXT = get_Shape($shape);
$colorTXT = get_Color($color);
$sizeTXT = get_Size($size);
$svg = drawImage($shape, $color, $size);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Рисовалка</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Рисовалка</h1>
            <p><b>Биты:</b> <?= str_pad(decbin($num), 3, '0', STR_PAD_LEFT) ?></p>
            <p><b>Форма:</b> <?=$shapeTXT?></p>
            <p><b>Цвет:</b> <?=$colorTXT?></p>
            <p><b>Размер:</b> <?=$sizeTXT?></p>
            <div class="image">
                <?= $svg ?>
            </div>
        <form method="GET">
            <input type="number" name="num" min="0" max="7" value="<?= $num ?>">
            <button>Ввод</button>
        </form>
    </div>
</body>
</html>