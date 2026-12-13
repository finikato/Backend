<?php
namespace Controllers;

use Core\Session;
use Models\Fixture;
use Models\User;

class StatsController {
    public function index() {//метод index — страница статистики
        $userId = Session::get('user_id');
        if (!$userId) {//проверка, авторизован ли пользователь
            header('Location: /auth/login');
            exit;
        }

        //если запрошена картинка
        if (isset($_GET['chart'])) {
            header('Content-Type: image/png');//говорим браузеру, что отдаем PNG-картинку
            try {
                //вызываем модель Fixture, которая сгенерирует график через PHPlot + GD и выведет его в браузер
                echo Fixture::renderChart($_GET['chart']);
            } catch (\Throwable $e) {//если что-то пошло не так
                http_response_code(500);//отдаем 500 и текст ошибки
                echo 'Ошибка: ' . $e->getMessage();
            }
            exit;
        }

        //Загрузка данных пользователя
        $u = User::getById($userId);
        $lang = $u['language'] ?? 'ru';

        $msg = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {//обработка формы генерации фикстур (POST)
            $n = Fixture::generate(60);//вызываем модель Fixture, чтобы сгенерировать 60 новых записей
            $msg = $lang === 'en' ? "Generated $n fixtures" : "Сгенерировано $n фикстур";
        }
        //Получаем общее количество фикстур в БД
        $total = Fixture::getStats()['total'];
        
        require __DIR__ . '/../Views/stats.php';
    }
}