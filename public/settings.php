<?php
require_once __DIR__ . '/../src/core.php';
$u = currentUser();
if (!$u) { header('Location: login.php'); exit; }

$saved = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $theme = in_array($_POST['theme'] ?? '', ['dark', 'white'], true) ? $_POST['theme'] : 'dark';
    $langPost  = in_array($_POST['language'] ?? '', ['ru','en'], true) ? $_POST['language'] : 'ru';
    
    $stmt = getDB()->prepare("UPDATE users SET theme = ?, language = ? WHERE id = ?");
    $stmt->bind_param('ssi', $theme, $langPost, $u['id']);
    $stmt->execute();
    
    setcookie('theme', $theme, time() + 86400 * 30, '/', '', false, true);#ставим куки на 30 дней пользователю
    setcookie('language', $langPost, time() + 86400 * 30, '/', '', false, true);#ставим куки на 30 дней пользователю
    
    $u['theme'] = $theme; 
    $u['language'] = $langPost;
    $saved = true;
}

$p = contentParams();
$lang = $p['language'];
$pageTitle = $lang === 'en' ? 'Settings' : 'Настройки';
require_once __DIR__ . '/head.php'; 
?>
<header class="topbar">
    <a href="index.php" class="brand"><img src="logo.jpg" alt="Logo" class="brand-logo" style="width: 32px; height: 32px; border-radius: 50%;">
            <span>Fin&Co</span></a>
    <nav>
        <a href="index.php"><?= $lang === 'en' ? 'Home' : 'Главная' ?></a>
        <a href="settings.php" class="active"><?= $lang === 'en' ? 'Settings' : 'Настройки' ?></a>
        <a href="upload.php"><?= $lang === 'en' ? 'Upload' : 'Загрузить' ?></a>
        <a href="logout.php" class="logout"><?= $lang === 'en' ? 'Logout' : 'Выйти' ?></a>
    </nav>
</header>
<main class="container">
    <div class="form-container auth-wrap">
        <legend><?= $lang === 'en' ? 'Settings' : 'Настройки' ?></legend>
        
        <?php if ($saved): ?>
            <div class="alert alert-success"><?= $lang === 'en' ? 'Saved' : 'Сохранено' ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-section">
                <label><?= $lang === 'en' ? 'Theme' : 'Тема' ?></label>
                <select name="theme">
                    <option value="dark" <?= $u['theme'] === 'dark' ? 'selected' : '' ?>>
                        <?= $lang === 'en' ? 'Dark' : 'Тёмная' ?>
                    </option>
                    <option value="white" <?= $u['theme'] === 'white' ? 'selected' : '' ?>>
                        <?= $lang === 'en' ? 'White' : 'Светлая' ?>
                    </option>
                </select>
                
                <label><?= $lang === 'en' ? 'Language' : 'Язык' ?></label>
                <select name="language">
                    <option value="ru" <?= $u['language'] === 'ru' ? 'selected' : '' ?>>Русский</option>
                    <option value="en" <?= $u['language'] === 'en' ? 'selected' : '' ?>>English</option>
                </select>
            </div>
            <button type="submit"><?= $lang === 'en' ? 'Save' : 'Сохранить' ?></button>
        </form>
    </div>
</main>
</body>
</html>