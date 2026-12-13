<?php
namespace Controllers;

use Core\Session;
use Models\User;

class SettingsController {
    public function index() {
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /auth/login');
            exit;
        }

        $u = User::getById($userId);
        $saved = false;//флаг: были ли настройки сохранены

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $theme = in_array($_POST['theme'] ?? '', ['dark', 'white'], true) ? $_POST['theme'] : 'dark';
            $langPost = in_array($_POST['language'] ?? '', ['ru', 'en'], true) ? $_POST['language'] : 'ru';
            
            User::updateSettings($userId, $theme, $langPost);//сохранение в БД 
            //установка cookie на 30 дней
            setcookie('theme', $theme, time() + 86400 * 30, '/', '', false, true);
            setcookie('language', $langPost, time() + 86400 * 30, '/', '', false, true);
            //обновляем данные в текущей переменной $u, чтобы форма сразу показала новые значения
            $u['theme'] = $theme;
            $u['language'] = $langPost;
            $saved = true;//ставим флаг, что настройки сохранены
        }

        $lang = $u['language'] ?? 'ru'; 
        
        $user = $u; 
        require __DIR__ . '/../Views/settings.php';
    }
}