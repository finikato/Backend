<?php
require_once __DIR__ . '/../src/core.php';
require_once __DIR__ . '/../src/files.php';

$u = currentUser();
$p = contentParams();
$lang = $p['language'];
$filesList = $u ? listFiles((int)$u['id']) : [];

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }#убираем опасные символы в названии файла и логина

$pageTitle = $lang === 'en' ? 'Home' : 'Главная';
require_once __DIR__ . '/head.php';
?>

    <header class="topbar">
        <a href="index.php" class="brand">
            <img src="logo.jpg" alt="Logo" class="brand-logo" style="width: 32px; height: 32px; border-radius: 50%;">
            <span>Fin&Co</span>
        </a>
        <nav>
            <?php if ($u): ?>
                <a href="index.php" class="active"><?= $lang === 'en' ? 'Home' : 'Главная' ?></a>
                <a href="settings.php"><?= $lang === 'en' ? 'Settings' : 'Настройки' ?></a>
                <a href="upload.php"><?= $lang === 'en' ? 'Upload' : 'Загрузить' ?></a>
                <a href="logout.php" class="logout"><?= $lang === 'en' ? 'Logout' : 'Выйти' ?></a>
            <?php else: ?>
                <a href="index.php" class="active"><?= $lang === 'en' ? 'Home' : 'Главная' ?></a>
                <a href="login.php"><?= $lang === 'en' ? 'Login' : 'Войти' ?></a>
                <a href="register.php"><?= $lang === 'en' ? 'Register' : 'Регистрация' ?></a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="container">
        <section class="hero">
            <h1><?= $lang === 'en' ? 'Welcome' : 'Добро пожаловать' ?>, <span class="accent"><?= e($p['login']) ?></span></h1>
            <p><?= $lang === 'en' ? 'Services available on this server' : 'Сервисы, доступные на этом сервере' ?></p>
        </section>

        <section id="services">
            <div class="services">
                <a href="legacy.php?service=drawer&num=2" class="service-card">
                    <div class="sc-body">
                        <div class="sc-title"><?= $lang === 'en' ? 'SVG Drawer' : 'Рисовалка SVG' ?></div>
                    </div>
                </a>
                <a href="legacy.php?service=sort&array=5,3,8,1,9,2" class="service-card">
                    <div class="sc-body">
                        <div class="sc-title"><?= $lang === 'en' ? 'Sorting' : 'Сортировка' ?></div>
                        <div class="sc-desc"><?= $lang === 'en' ? 'Selection sort' : 'Сортировка выбором' ?></div>
                    </div>
                </a>
                <a href="legacy.php?service=server" class="service-card">
                    <div class="sc-body">
                        <div class="sc-title"><?= $lang === 'en' ? 'Server' : 'Сервер' ?></div>
                    </div>
                </a>
            </div>
        </section>

        <section class="card" style="max-width: 800px; margin: 0 auto;">
            <legend><?= $lang === 'en' ? 'My files (PDF)' : 'Мои файлы (PDF)' ?></legend>
            <?php if (!$u): ?>
                <p class="muted"><?= $lang === 'en' ? 'Log in to see your files.' : 'Войдите, чтобы увидеть свои файлы.' ?></p>
            <?php elseif (empty($filesList)): ?>
                <p class="muted"><?= $lang === 'en' ? 'No files yet.' : 'Пока нет файлов.' ?> <a href="upload.php"><?= $lang === 'en' ? 'Upload first ->' : 'Загрузите первый ->' ?></a></p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th><?= $lang === 'en' ? 'File' : 'Файл' ?></th>
                            <th><?= $lang === 'en' ? 'Size' : 'Размер' ?></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($filesList as $f): ?>
                        <tr>
                            <td><?= e($f['filename']) ?></td>
                            <td><?= round($f['size']/1024, 1) ?> <?= $lang === 'en' ? 'KB' : 'КБ' ?></td>
                            <td style="text-align: right;">
                                <a href="download.php?id=<?= $f['id'] ?>" class="btn" style="padding: 6px 12px; font-size: 0.85rem;">
                                    <?= $lang === 'en' ? 'Download' : 'Скачать' ?>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>