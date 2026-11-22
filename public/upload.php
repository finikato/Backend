<?php
require_once __DIR__ . '/../src/core.php';
require_once __DIR__ . '/../src/files.php';

$u = currentUser();
if (!$u) { header('Location: login.php'); exit; }

$p = contentParams();
$lang = $p['language'];
$msg = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf'])) {
    $res = uploadPdf((int)$u['id'], $_FILES['pdf']);
    isset($res['error']) ? $error = $res['error'] : $msg = $lang === 'en' ? 'File uploaded!' : 'Файл загружен!';
}

$pageTitle = $lang === 'en' ? 'Upload PDF' : 'Загрузка PDF';
?>
<header class="topbar">
    <meta charset="UTF-8">
    <a href="index.php" class="brand"><img src="logo.jpg" alt="Logo" class="brand-logo" style="width: 32px; height: 32px; border-radius: 50%;">
            <span>Fin&Co</span></a>
            <link rel="stylesheet" href="style.css?v=103">
    <nav>
        <a href="index.php"><?= $lang === 'en' ? 'Home' : 'Главная' ?></a>
        <a href="settings.php"><?= $lang === 'en' ? 'Settings' : 'Настройки' ?></a>
        <a href="upload.php" class="active"><?= $lang === 'en' ? 'Upload' : 'Загрузить' ?></a>
        <a href="logout.php" class="logout"><?= $lang === 'en' ? 'Logout' : 'Выйти' ?></a>
    </nav>
</header>

<main class="container">
    <div class="form-container auth-wrap">
        <legend><?= $lang === 'en' ? 'Upload PDF' : 'Загрузка PDF' ?></legend>
        <?php if ($msg): ?><div class="alert alert-success"><?= $msg ?> <a href="index.php">-></a></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-section">
                <input type="file" name="pdf" id="pdf-file" accept="application/pdf" required 
                       style="display: none;" 
                       onchange="document.getElementById('file-label').innerHTML = '<b>' + this.files[0].name + '</b>'">
                
                <label for="pdf-file" class="btn btn-secondary" style="display:block; cursor:pointer; padding: 15px; text-align: center; margin-bottom: 15px; border: 2px dashed var(--glass-border);">
                    <?= $lang === 'en' ? 'Choose PDF file' : 'Выберите PDF файл' ?>
                </label>
                
                <div id="file-label" style="text-align: center; color: #cfc8dc; margin-bottom: 20px;">
                    <?= $lang === 'en' ? 'No file chosen' : 'Файл не выбран' ?>
                </div>
            </div>
            
            <button type="submit" class="btn" style="width:100%;"><?= $lang === 'en' ? 'Upload' : 'Загрузить' ?></button>
        </form>
    </div>
</main>
</body>
</html>