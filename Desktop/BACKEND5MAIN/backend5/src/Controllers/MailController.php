<?php
namespace Controllers;

use Core\Session;
use Models\User;
use Models\GameMailSystem;

class MailController {#Объявляем класс MailController
    private GameMailSystem $mailSystem;#Свойство для хранения объекта почтовой системы

    public function __construct() {#конструктор
        $this->mailSystem = new GameMailSystem();#создаём объект игровой почты
        if (!Session::get('user_id')) {#Проверяем: если пользователь не авторизован
            header('Location: /auth/login'); 
            exit;
        }
    }

    public function index() {//вывод страницы почты
        $userId = Session::get('user_id');//получаем id пользователя
        $u = User::getById($userId);//считываем его данные
        $claimMessage = '';
        $lang = $u['language'] ?? 'ru';

        //получение награды из письма
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['claim_reward'])) {
            //вызываем метод claimReward, передаем ID письма и ID пользователя
            $res = $this->mailSystem->claimReward((int)$_POST['message_id'], $userId);
            //формируем HTML-уведомление
            $claimMessage = "<div class='alert alert-" . (isset($res['error']) ? 'error' : 'success') . "'>" . ($res['error'] ?? $res['success'] ?? '') . "</div>";
            //обновляем данные пользователя
            $u = User::getById($userId);
        }

        //отправка системного письма с наградами
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_mail'])) {
            $rewardIds = $_POST['reward_ids'] ?? [];//получаем список ID наград из чекбоксов
            if (empty($rewardIds)) {//если ни одна награда не выбрана
                $msg = $lang === 'en' ? 'Select at least one reward' : 'Выберите хотя бы одну награду';
                $claimMessage = "<div class='alert alert-error'>$msg</div>";//выводим ошибку
            } else {
                //отправляем письмо через модель, преобразуя ID наград в целые числа
                $this->mailSystem->sendSystemMail($userId, $_POST['subject'], $_POST['body'], array_map('intval', $rewardIds));
                //перенаправляем на ту же страницу, чтобы обновить список писем
                header('Location: /mail'); 
                exit;
            }
        }

        //ОБРАБОТКА: Отправка письма другому игроку
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_player_mail'])) {
            $search = trim($_POST['target_search'] ?? '');//ищем игрока по email или ID
            if (empty($search)) {//если данных нет
                //выводим ошибу
                $msg = $lang === 'en' ? 'Enter player Email or ID' : 'Введите Email или ID игрока';
                $claimMessage = "<div class='alert alert-error'>$msg</div>";
            } else {
                $target = $this->mailSystem->findPlayerByIdOrEmail($search);//Ищем игрока в БД
                if (!$target) {//если игрок не найден
                    //выводим ошибу
                    $msg = $lang === 'en' ? 'Player not found' : 'Игрок не найден';
                    $claimMessage = "<div class='alert alert-error'>$msg</div>";
                } else {
                   //отправляем письмо от текущего пользователя целевому игроку
                    $this->mailSystem->sendPlayerMail($userId, (int)$target['id'], $_POST['subject'], $_POST['body']);
                    //выводим сообщение об успехе
                    $msg = $lang === 'en' ? "Message sent to player <b>{$target['name']}</b>" : "Письмо отправлено игроку <b>{$target['name']}</b>";
                    $claimMessage = "<div class='alert alert-success'>$msg</div>";
                }
            }
        }
        //Удаление письма от игрока
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_mail'])) {
            $res = $this->mailSystem->deletePlayerMail((int)$_POST['message_id'], $userId);//пытаемся удалить письмо
            if ($res) {//если удалено - обновляем страницу
                header('Location: /mail'); 
                exit;
            } else {//Если не удалось - выводим ошибку
                $msg = $lang === 'en' ? 'Failed to delete message' : 'Не удалось удалить сообщение';
                $claimMessage = "<div class='alert alert-error'>$msg</div>";
            }
        }

        $inbox = $this->mailSystem->getInbox($userId);//получаем список всех писем для текущего пользователя
        $currentMailId = isset($_GET['id']) ? (int)$_GET['id'] : (!empty($inbox) ? $inbox[0]['id'] : 0);//определяем, какое письмо открыто
        $currentMail = null;//переменные для текущего письма и его наград
        $currentRewards = [];

        foreach ($inbox as $msg) {//проходим по всем письмам, чтобы найти то, которое нужно открыть
            if ($msg['id'] == $currentMailId) { 
                $currentMail = $msg;//нашли нужное письмо — сохраняем его
                $currentRewards = $this->mailSystem->getMessageRewards($currentMailId);//загружаем награды, прикрепленные к этому письму
                break; 
            }
        }
        //получаем список всех доступных наград
        $rewards = $this->mailSystem->getAvailableRewards();
        
        require __DIR__ . '/../Views/mail.php';
    }
}