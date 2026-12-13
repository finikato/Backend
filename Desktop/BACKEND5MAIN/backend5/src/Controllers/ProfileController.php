<?php
namespace Controllers;

use Core\Session;
use Core\Database;
use Models\User;
use Models\GameMailSystem;

class ProfileController {
    public function index() {//метод index - показывает страницу профиля
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /auth/login');
            exit;
        }

        $u = User::getById($userId);
        $lang = $u['language'] ?? 'ru';
        
        $viewUserId = isset($_GET['id']) ? (int)$_GET['id'] : $userId;#если есть id считываем чужой профиль, иначе свой
        $isOwnProfile = ($viewUserId === $userId);//флаг: true, если смотрим свой профиль

        //если смотрим свой - берем $u. Если чужой - ищем в БД по $viewUserId
        $profileUser = $viewUserId === $userId ? $u : User::getById($viewUserId);
        
        if (!$profileUser) {//если такого пользователя нет в БД
            header('Location: /profile');//перенаправляем на свой профиль
            exit;
        }

        $msg = '';
        $error = '';

        //обработка загрузки аватара
        if ($isOwnProfile && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
            $file = $_FILES['avatar'];//аватарка
       
            if ($file['error'] !== UPLOAD_ERR_OK) {
                switch ($file['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                    case UPLOAD_ERR_FORM_SIZE:
                        $error = $lang === 'en' ? 'File is too large (server limit exceeded).' : 'Файл слишком большой (превышен лимит сервера).';
                        break;
                    case UPLOAD_ERR_PARTIAL:
                        $error = $lang === 'en' ? 'The file was only partially uploaded.' : 'Файл был загружен только частично.';
                        break;
                    case UPLOAD_ERR_NO_FILE:
                        $error = $lang === 'en' ? 'No file was uploaded.' : 'Файл не был загружен.';
                        break;
                    default:
                        $error = $lang === 'en' ? 'File upload error.' : 'Ошибка загрузки файла.';
                        break;
                }
            } 
            elseif ($file['size'] > 10 * 1024 * 1024) {
                $error = $lang === 'en' ? 'Avatar size must not exceed 10 MB.' : 'Размер аватара не должен превышать 10 МБ.';
            } 
            else {//Проверка MIME-типа
                $finfo = finfo_open(FILEINFO_MIME_TYPE);//Открываем определитель типа файла
                $mime = finfo_file($finfo, $file['tmp_name']);//Получаем MIME-тип из файла
                $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];//список разрешенных MIME-типов
                
                if (!in_array($mime, $allowedMimes)) {//если MIME-тип не входит в список разрешенных
                    $error = $lang === 'en' ? 'Only images are allowed (JPG, PNG, GIF, WEBP).' : 'Разрешены только изображения (JPG, PNG, GIF, WEBP).';
                } else {//если MIME-тип правильный, идем дальше
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));//берем расширение из оригинального имени файла и переводим в нижний регистр
                    $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];//список разрешенных расширений
                    
                    if (!in_array($ext, $allowedExts)) {//если расширение не входит в список
                        $error = $lang === 'en' ? 'Invalid file extension.' : 'Недопустимое расширение файла.';
                    } else {//если расширение правильное, идем дальше
                        $newName = 'avatar_' . $u['id'] . '_' . time() . '.' . $ext;//генерируем уникальное имя для файла
                        $uploadDir = '/var/www/html/uploads/';//папка, куда сохраняем аватар
                        
                        if (!is_dir($uploadDir)) {//tсли папки uploads нет - создаем её
                            @mkdir($uploadDir, 0777, true);//0777 — полные права, true - рекурсивно
                        }
                        //move_uploaded_file берет временный файл из tmp и кладет его в нашу папку
                        if (move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
                            //если у пользователя уже был аватар и он существует на диске — удаляем его
                            if (!empty($u['avatar']) && file_exists(__DIR__ . '/../../public/' . $u['avatar'])) {
                                unlink(__DIR__ . '/../../public/' . $u['avatar']);
                            }
                            //путь, который запишем в БД
                            $avatarPath = 'uploads/' . $newName;
                            //подготавливаем запрос в БД
                            $stmt = Database::getConnection()->prepare("UPDATE users SET avatar = ? WHERE id = ?");
                            $stmt->bind_param('si', $avatarPath, $u['id']);
                            $stmt->execute();
                            
                            $u = User::getById($userId);
                            $profileUser = $u;
                            $msg = $lang === 'en' ? 'Avatar updated successfully!' : 'Аватар успешно обновлен!';
                        } else {
                            $error = $lang === 'en' ? 'Failed to save file on server. Check permissions.' : 'Не удалось сохранить файл на сервере. Проверьте права доступа.';
                        }
                    }
                }
            }
        }

        $currentLevel = $profileUser['level'] ?? 1;
        $currentExp = $profileUser['exp'] ?? 0;
        $expNeeded = round(100 * pow(1.2, $currentLevel - 1));
        $progressPercent = $expNeeded > 0 ? min(100, ($currentExp / $expNeeded) * 100) : 0;

        $inventory = [];//загружаем инвентарь
        if ($isOwnProfile) {//если наш инвентарь
            $mailSystem = new GameMailSystem();//Создаем объект GameMailSystem
            $inventory = $mailSystem->getUserInventory($userId);#сохраняем наш инвентарь
        }

        require __DIR__ . '/../Views/profile.php';
    }
}