<?php

function getDB(): mysqli {#подключение к БД с типом возвращения базы данных
    static $c = null;#запоминаем соединение, который выживает между вызовами
    if (!$c) {#если соединения ещё не существует
        $c = new mysqli(#создаём новый объект бд
            getenv('DB_HOST') ?: 'db',
            getenv('DB_USER') ?: 'user',
            getenv('DB_PASS') ?: 'password',
            getenv('DB_NAME') ?: 'appDB'
        );
        if ($c->connect_error) die('DB connection failed: ' . $c->connect_error);#вывод ошибки
        $c->set_charset('utf8mb4');#устанавливаем кодировку русских символов
    }
    return $c;
}

class DBSessionHandler implements SessionHandlerInterface { #объявляем класс обработчика сессий секций
    private mysqli $db; #объект БД
    public function __construct(mysqli $db) { $this->db = $db; }#конструктор
    public function open(string $p, string $n): bool { return true; }#передаём путь и имя, возвращаем true, если всё ок
    public function close(): bool { return true; }#закрытие бд
    public function read(string $id): string|false {#считываем id из куки и возвращаем строку или false
        $s = $this->db->prepare("SELECT data FROM sessions WHERE id=?");#считываем в таблице сессию по шв
        $s->bind_param('s', $id); $s->execute();#выполняем запрос
        return $s->get_result()->fetch_assoc()['data'] ?? '';#
    }
    public function write(string $id, string $data): bool {#сохраняем сессию
        $uid = $_SESSION['user_id'] ?? null;#считываем id пользователя
        $s = $this->db->prepare("INSERT INTO sessions(id,user_id,data) VALUES(?,?,?)#вставляем новую сессию
                                 ON DUPLICATE KEY UPDATE user_id=VALUES(user_id),data=VALUES(data)");
        $s->bind_param('sis', $id, $uid, $data);#подставляем данные в sql запрос
        return $s->execute();#выполняем запрос
    }
    public function destroy(string $id): bool {#удаляем сессию
        $s = $this->db->prepare("DELETE FROM sessions WHERE id=?");#запрос на удаление строки сессии
        $s->bind_param('s', $id); return $s->execute();#подставляем параметр id и выполняем запрос
    }
    public function gc(int $t): int|false {#собираем мусор
        $s = $this->db->prepare("DELETE FROM sessions WHERE updated_at < NOW()-INTERVAL ? SECOND");#если сессия существует больше t секунд - удаляем
        $s->bind_param('i', $t); $s->execute(); return $s->affected_rows;#подставляем параметр, выполняем запрос и возвращаем количество строк
    }
}

function startSession(): void {#начинаем сессию
    if (session_status() === PHP_SESSION_ACTIVE) return;#если сессия активна - выходим
    session_set_save_handler(new DBSessionHandler(getDB()), true);#подключаем обработчик сессий и передаём ему соединение БД
    session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'path'=>'/']);
    #Настраиваем куки: 
    #1)Отключаем возможность внедрить JavaScript;
    #2)Lax - куки работает только внутри сайта + по ссылкам переходам(get)
    #3)все url адресса начинающие с /
    session_name('APPSESSID');#называем сессию
    session_start();#начинаем сессию
}

function currentUser(): ?array {#проверка пользователя(возвращает массив или null)
    startSession();#начинаем сессию, если она ещё не начата
    if (empty($_SESSION['user_id'])) return null;#если в сессии нет user_id - возвращаем null
    $s = getDB()->prepare("SELECT id, name, email, theme, language FROM users WHERE id=?");#достаём из сущности users по id пльзователя - параметры
    $s->bind_param('i', $_SESSION['user_id']); $s->execute();#подставляем значение и выполняем запрос
    return $s->get_result()->fetch_assoc() ?: null;#считываем строку, как ассоциативный массив
}

function login(string $email, string $pass): bool {#проверка почты и пароля - если совпали, то логиним пользователя
    $s = getDB()->prepare("SELECT id,password FROM users WHERE email=?");
    $s->bind_param('s', $email); $s->execute();
    $u = $s->get_result()->fetch_assoc();#находим id и пароль к email
    if ($u && password_verify($pass, $u['password'])) {#если пользователь с такой почтой существует и введёный пароль совпадает, то логиним пользователя
        startSession(); session_regenerate_id(true);# начинаем новую сессию и меняем id сессии
        $_SESSION['user_id'] = (int)$u['id'];#записываем user_id в сессию
        return true;
    }
    return false;
}

function logout(): void {
    startSession(); $_SESSION = []; session_destroy();#запускаем сессию и очищаем переменную
}

function contentParams(): array {
    $u = currentUser();#запоминаем текущего пользователя
    if ($u) {#если пользователь залогинен
        return [#считываем параметры, если их нет среди вариантов, выбираем по умолчанию
            'login'    => $u['name'],
            'theme'    => in_array($u['theme'] ?? '', ['dark', 'white'], true) ? $u['theme'] : 'dark',
            'language' => in_array($u['language'] ?? '', ['ru','en'], true) ? $u['language'] : 'ru',
        ];
    }#берём тему и язык из куки для гостя, иначе по умолчанию
    $theme = $_COOKIE['theme'] ?? 'dark';
    $lang  = $_COOKIE['language'] ?? 'ru';
    return [
        'login'    => 'Гость',
        'theme'    => in_array($theme, ['dark', 'white'], true) ? $theme : 'dark',
        'language' => in_array($lang, ['ru','en'], true) ? $lang : 'ru',
    ];
}

function themeClass(string $t): string {#считываем тему
    return match($t) {#меняем по ключу название под css
        'white' => 'theme-white',
        default => 'theme-dark'
    };
}

function requireAuth(): array {#Проверка залогинен ли пользователь
    $u = currentUser();
    if (!$u) { header('Location: login.php'); exit; }#если пользователь не существует - отправить на страницу авторизации
    return $u;# иначе возвращаем данные пользователя
}