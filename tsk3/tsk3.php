<?php
include 'fun.php';

$info = getSystemInfo();
$files = getFileList();
$processes = getProcessList();
$memory = getMemoryInfo();
$disk = getDiskInfo();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Информация о сервере</title>
</head>
<body>
    <h1>Информация о сервере</h1>

    <div class="card">
        <h2>Системная информация</h2>
        <div class="info">
            <p><b>PHP Version:</b> <?= $info['php_version'] ?></p>
            <p><b>Пользователь:</b> <?= trim($info['whoami']) ?></p>
            <p><b>ID:</b> <?= trim($info['id']) ?></p>
            <p><b>Hostname:</b> <?= trim($info['hostname']) ?></p>
            <p><b>Сервер:</b> <?= $info['server_software'] ?></p>
            <p><b>Server Name:</b> <?= $info['server_name'] ?></p>
            <p><b>Document Root:</b> <?= $info['document_root'] ?></p>
        </div>
    </div>

    <div class="card">
        <h2>Файлы</h2>
        <pre><?= htmlspecialchars($files) ?></pre>
    </div>

    <div class="card">
        <h2>Процессы</h2>
        <pre><?= htmlspecialchars($processes) ?></pre>
    </div>

    <div class="card">
        <h2>Память</h2>
        <pre><?= htmlspecialchars($memory) ?></pre>
    </div>

    <div class="card">
        <h2>Диск</h2>
        <pre><?= htmlspecialchars($disk) ?></pre>
    </div>
</body>
</html>