<?php
namespace Controllers;

use Core\Session;#подключаем класс Session
use Models\File;#подключаем модель File

class FileController {
    public function index() {#показывает страницу с загрузкой и списком файлов
        $userId = Session::get('user_id');#получаем текущего пользователя из сессии
        if (!$userId) {#иначе перенаправляем на страницу входа
            header('Location: /auth/login');
            exit;
        }

        $msg = '';
        $error = '';

        #если форма была отправлена (POST) и в ней есть файл 'pdf'
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf'])) {
            $res = File::savePdf($userId, $_FILES['pdf']);#вызываем модель File, чтобы сохранить PDF в БД
            if (isset($res['error'])) { #Если модель вернула ошибку — записываем её в $error
                $error = $res['error'];
            } else {
                $msg = 'Файл успешно загружен!';
            }
        }

        $files = File::findByUser($userId);#Получаем список всех файлов текущего пользователя из БД
        require __DIR__ . '/../Views/file.php';#подключаем html страницу
    }

    public function download() {
        $userId = Session::get('user_id');#получаем текущего пользователя из сессии
        if (!$userId) {
            header('Location: /auth/login');
            exit;
        }

        $id = (int)($_GET['id'] ?? 0);
        $file = File::findById($id, $userId);#Ищем файл по id

        if (!$file) {#Если файл не найден или принадлежит другому пользователю
            http_response_code(404);
            echo 'Файл не найден';
            exit;
        }

        header('Content-Type: application/pdf');#Говорим браузеру, что отдаём PDF
        header('Content-Disposition: attachment; filename="' . rawurlencode($file['filename']) . '"');#Говорим браузеру, что это вложение (скачать), и указываем имя файла
        header('Content-Length: ' . $file['size']);#Указываем размер файла
        echo $file['content'];#отдаём файл
        exit;
    }
}