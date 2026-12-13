<?php 
use Core\Session; 
use Core\Database;

//Определяем тему и язык для текущей страницы
$user = null;
$userId = Session::get('user_id');

if ($userId) {
    $stmt = Database::getConnection()->prepare("SELECT theme, language FROM users WHERE id=?");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
}
$theme = $user['theme'] ?? ($_COOKIE['theme'] ?? 'dark');
$lang = $user['language'] ?? ($_COOKIE['language'] ?? 'ru');
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle ?? 'Игровая почта') ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="theme-<?= $theme ?>">
<header class="topbar">
    <a href="/" class="brand">
        <img src="/uploads/logo.jpg" alt="Logo" class="brand-logo">
        <span>Fin&Co</span>
    </a>
    <nav>
        <?php if ($userId): ?>
            <a href="/mail"><?= $lang === 'en' ? 'Mail' : 'Почта' ?></a>
            <a href="/profile"><?= $lang === 'en' ? 'Profile' : 'Профиль' ?></a>
            <a href="/stats"><?= $lang === 'en' ? 'Statistics' : 'Статистика' ?></a>
            <a href="/settings"><?= $lang === 'en' ? 'Settings' : 'Настройки' ?></a>
            <a href="/file"><?= $lang === 'en' ? 'Files' : 'Файлы' ?></a>
            <a href="/auth/logout" class="logout"><?= $lang === 'en' ? 'Logout' : 'Выйти' ?></a>
        <?php else: ?>
            <a href="/auth/login"><?= $lang === 'en' ? 'Login' : 'Вход' ?></a>
            <a href="/auth/register"><?= $lang === 'en' ? 'Register' : 'Регистрация' ?></a>
        <?php endif; ?>
    </nav>
</header>
<div class="container">
    <?= $content ?>
</div>
</body>
</html>