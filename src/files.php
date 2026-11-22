<?php
require_once __DIR__ . '/core.php';

function uploadPdf(int $uid, array $f): array {#функция загрузки pdf (передаём id пользователя и массив с данными о загруженном файле)
    if (($f['error'] ?? 1) !== UPLOAD_ERR_OK) return ['error'=>'Ошибка'];#если при загрузке была ошибка, верни ошибку 
    if ($f['type'] !== 'application/pdf') return ['error'=>'Только PDF'];#если браузер считал, что  это не пдф, выдай отказ(MIME-тип)
    $content = file_get_contents($f['tmp_name']);#читаем файл
    $s = getDB()->prepare("INSERT INTO files(user_id,filename,mime_type,content,size)#записываем файл в бд
                           VALUES(?,?,'application/pdf',?,?)");
    $null = null;
    $s->bind_param('isbi', $uid, $f['name'], $null, $f['size']);#подставляем параметры
    $s->send_long_data(2, $content); $s->execute();#отправляем содержимое в content(на 3 позицию)
    return ['id'=>getDB()->insert_id, 'name'=>$f['name']];#возвращаем id файла и его имя
}
function listFiles(int $uid): array {#список файлов
    $s = getDB()->prepare("SELECT id,filename,size FROM files WHERE user_id=? ORDER BY id DESC");#считываем данные файлов пользователя с определённым id
    $s->bind_param('i', $uid); $s->execute();
    return $s->get_result()->fetch_all(MYSQLI_ASSOC);#возвращаем все строки как ассоциативныен массивы по названию колонок
}
function getFile(int $id, int $uid): ?array {#получение файла
    $s = getDB()->prepare("SELECT * FROM files WHERE id=? AND user_id=?");#устанавливаем соединение, считываем файл по id файла и id пользователя
    $s->bind_param('ii', $id, $uid); $s->execute();
    return $s->get_result()->fetch_assoc() ?: null;#возвращаем массив с данными файла
}