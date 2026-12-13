<?php 
$pageTitle = 'PDF Файлы';
ob_start(); 
?>

<div class="card">
    <legend>Загрузка PDF</legend>
    
    <?php if ($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-section">
            <label for="pdf-file" class="btn btn-secondary" style="display:block; cursor:pointer; padding: 15px; text-align: center; border: 2px dashed var(--border);">
                Выберите PDF файл
            </label>
            <input type="file" name="pdf" id="pdf-file" accept="application/pdf" required style="display: none;" onchange="document.getElementById('file-label').innerHTML = '<b>' + this.files[0].name + '</b>'">
            <div id="file-label" style="text-align: center; margin-bottom: 20px;">Файл не выбран</div>
        </div>
        <button type="submit" class="btn" style="width:100%;">Загрузить</button>
    </form>
</div>

<div class="card" style="margin-top: 20px;">
    <legend>Мои файлы</legend>
    <?php if (empty($files)): ?>
        <p>У вас пока нет загруженных файлов.</p>
    <?php else: ?>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>Файл</th>
                    <th>Размер</th>
                    <th style="text-align: right;">Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($files as $f): ?>
                <tr>
                    <td><?= htmlspecialchars($f['filename']) ?></td>
                    <td><?= round($f['size']/1024, 1) ?> КБ</td>
                    <td style="text-align: right; vertical-align: middle;">
                        <a href="/file/download?id=<?= $f['id'] ?>" class="btn" style="padding: 6px 12px; font-size: 0.85rem; margin: 4px 0; display: inline-block;">Скачать</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/layout.php'; 
?>