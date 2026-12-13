<?php 
$pageTitle = $lang === 'en' ? 'Settings' : 'Настройки';
ob_start(); 
?>

<div class="form-container auth-wrap">
    <legend><?= $lang === 'en' ? 'Settings' : 'Настройки' ?></legend>
    
    <?php if ($saved): ?>
        <div class="alert alert-success"><?= $lang === 'en' ? 'Saved' : 'Сохранено' ?></div>
    <?php endif; ?>
    
    <form method="POST" action="/settings">
        <div class="form-section">
            <label><?= $lang === 'en' ? 'Theme' : 'Тема' ?></label>
            <select name="theme">
                <option value="dark" <?= ($user['theme'] ?? 'dark') === 'dark' ? 'selected' : '' ?>>
                    <?= $lang === 'en' ? 'Dark' : 'Тёмная' ?>
                </option>
                <option value="white" <?= ($user['theme'] ?? 'dark') === 'white' ? 'selected' : '' ?>>
                    <?= $lang === 'en' ? 'White' : 'Светлая' ?>
                </option>
            </select>
            
            <label><?= $lang === 'en' ? 'Language' : 'Язык' ?></label>
            <select name="language">
                <option value="ru" <?= ($user['language'] ?? 'ru') === 'ru' ? 'selected' : '' ?>>Русский</option>
                <option value="en" <?= ($user['language'] ?? 'ru') === 'en' ? 'selected' : '' ?>>English</option>
            </select>
        </div>
        <button type="submit"><?= $lang === 'en' ? 'Save' : 'Сохранить' ?></button>
    </form>
</div>

<?php 
$content = ob_get_clean();//забираем весь HTML-код из буфера в переменную $content.
require __DIR__ . '/layout.php';//подключаем общий шаблон (layout.php)
?>