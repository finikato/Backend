<?php
namespace Controllers;#пространство имён

use Core\Session;#импорт классов
use Core\Database;
use Models\User;

class AuthController {#объявление классов
    public function login() {#вход в систему
        if (Session::get('user_id')) {#проверяем авторизован ли пользователь
            header('Location: /mail');#перенаправляем на страницу с почтой
            exit;#выходим
        }

        //Получаем язык для ошибок (если пользователь еще не вошел, берем из куки или ru)
        $lang = $_COOKIE['language'] ?? 'ru';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $u = User::authenticate($email, $password);#считываем пользователя 
            if ($u) {#считываем пользователя
                Session::set('user_id', (int)$u['id']);#записывает его ID в сессию 
                session_regenerate_id(true);#меняет ID сессии на новый, чтобы злоумышленник не мог украсть старый ID и войти под пользователем
                header('Location: /mail');#записывает его ID в сессию 
                exit;
            }
            $error = $lang === 'en' ? 'Wrong email or password' : 'Неверный email или пароль';
        }

        require __DIR__ . '/../Views/login.php';#подключает HTML-шаблон
    }

    public function register() {
        if (Session::get('user_id')) {
            header('Location: /mail');
            exit;
        }

        $lang = $_COOKIE['language'] ?? 'ru';
        $error = '';
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name  = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';

            if (!$name || !$email || !$pass) {
                $error = $lang === 'en' ? 'Fill in all fields' : 'Заполните все поля';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = $lang === 'en' ? 'Invalid email' : 'Некорректный email';
            } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $pass)) {
                $error = $lang === 'en' ? 'Password can contain only English letters and numbers' : 'Пароль может содержать только английские буквы и цифры';
            } else {
                try {
                    User::create($name, $email, $pass);#вызов статического метода create у модели User
                    $success = true;
                } catch (\mysqli_sql_exception $e) {#ловим ошибки с бд
                    if ($e->getCode() === 1062) {#если у нас дубликат почты
                        $error = $lang === 'en' ? 'This email is already registered' : 'Этот email уже зарегистрирован';
                    } else {
                        $error = $lang === 'en' ? 'Registration error' : 'Ошибка при регистрации';
                    }
                }
            }
        }

        require __DIR__ . '/../Views/register.php';#Подключаем html
    }

    public function logout() {
        Session::destroy();#уничтожаем сессию пользователя
        header('Location: /auth/login');#Отправляет HTTP-заголовок Location, который говорит браузеру: "Перейди на другой URL"
        exit;
    }
}