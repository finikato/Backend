<?php
require_once __DIR__ . '/../src/core.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {#проверяем отправлена ли форма
    if (login($_POST['email'] ?? '', $_POST['password'] ?? '')) {#если данные верны
        header('Location: index.php');#переносим на главную страницу
        exit;
    }
    $error = true;
}
$p = contentParams();
$lang = $p['language'];
$pageTitle = $lang === 'en' ? 'Login' : 'Вход';
require_once __DIR__ . '/head.php';
?>
<header class="topbar">
    <a href="index.php" class="brand">
            <img src="logo.jpg" alt="Logo" class="brand-logo" style="width: 32px; height: 32px; border-radius: 50%;">
            <span>Fin&Co</span>
    </a>
    <nav>
        <a href="index.php"><?= $lang === 'en' ? 'Home' : 'Главная' ?></a>
        <a href="login.php" class="active"><?= $lang === 'en' ? 'Login' : 'Войти' ?></a>
        <a href="register.php"><?= $lang === 'en' ? 'Register' : 'Регистрация' ?></a>
    </nav>
</header>
<main class="container">
    <div class="form-container auth-wrap">
        <legend><?= $lang === 'en' ? 'Login' : 'Вход' ?></legend>
        <?php if ($error): ?><div class="alert alert-error"><?= $lang === 'en' ? 'Wrong email or password' : 'Неверный email или пароль' ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-section">
                <label><?= $lang === 'en' ? 'Email' : 'Email' ?></label>
                <input name="email" type="email" placeholder="example@mail.ru" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                <label><?= $lang === 'en' ? 'Password' : 'Пароль' ?></label>
                <input name="password" type="password" placeholder="<?= $lang === 'en' ? 'Enter password' : 'Введите пароль' ?>" required>
            </div>
            <button type="submit"><?= $lang === 'en' ? 'Login' : 'Войти' ?></button>
        </form>
        <p style="margin-top:16px;"><?= $lang === 'en' ? "Don't have an account?" : 'Нет аккаунта?' ?> <a href="register.php" style="color:#9cc1ff;"><?= $lang === 'en' ? 'Register' : 'Зарегистрироваться' ?></a></p>
    </div>
</main>
</html>