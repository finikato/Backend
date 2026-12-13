<?php
namespace Core;

use mysqli;

class Database {
    private static ?mysqli $instance = null;//свойство для хранения экземпляра соединения

    public static function getConnection(): mysqli {//метод для получения соединения
        if (self::$instance === null) {//если соединения еще нет
            self::$instance = new mysqli(//создаем новое соединение через mysqli
                getenv('DB_HOST') ?: 'db',
                getenv('DB_USER') ?: 'user',
                getenv('DB_PASS') ?: 'password',
                getenv('DB_NAME') ?: 'appDB'
            );
            if (self::$instance->connect_error) {//проверка на ошибку подключения
                die('DB connection failed: ' . self::$instance->connect_error);
            }
            self::$instance->set_charset('utf8mb4');//устанавливаем кодировку UTF-8
        }
        return self::$instance;//возвращаем соединение
    }
}