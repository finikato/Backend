<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Session.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Models/GameMailSystem.php';
require_once __DIR__ . '/../src/Models/Fixture.php';         
require_once __DIR__ . '/../src/Controllers/AuthController.php';
require_once __DIR__ . '/../src/Controllers/MailController.php';
require_once __DIR__ . '/../src/Controllers/ProfileController.php';
require_once __DIR__ . '/../src/Controllers/StatsController.php';
require_once __DIR__ . '/../src/Controllers/SettingsController.php';
require_once __DIR__ . '/../src/Models/File.php';
require_once __DIR__ . '/../src/Controllers/FileController.php';

ini_set('display_errors', '1');#выводи ошибку на экран, если возникнет
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

use Core\Session;
Session::start();#начинаем сессию

$url = $_GET['url'] ?? 'auth/login';#получаем и разбираем наш url
$url = trim($url, '/'); 
$parts = explode('/', $url);

$controllerName = ucfirst($parts[0] ?? 'mail') . 'Controller';#Считывем контроллер и метод
$methodName = $parts[1] ?? 'index';#определяем метод или 
$params = array_slice($parts, 2);

$controllerClassWithNs = "Controllers\\" . $controllerName;#Создание объекта Контроллера
$controllerClassWithoutNs = $controllerName;

if (class_exists($controllerClassWithNs)) {
    $controller = new $controllerClassWithNs();
} elseif (class_exists($controllerClassWithoutNs)) {
    $controller = new $controllerClassWithoutNs();
} else {
    http_response_code(404);
    die("404 - Контроллер $controllerName не найден");
}

if (method_exists($controller, $methodName)) {
    call_user_func_array([$controller, $methodName], $params);
} else {
    http_response_code(404);
    die("404 - Метод $methodName не найден в контроллере $controllerName");
}