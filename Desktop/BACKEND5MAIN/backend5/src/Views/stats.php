<?php 
// Перевод заголовка вкладки
$pageTitle = $lang === 'en' ? 'Statistics' : 'Статистика';
ob_start(); 
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <legend><?= $lang === 'en' ? 'Fixtures' : 'Фикстуры' ?></legend>
    
    <?php if (!empty($msg)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    
    <p style="margin-bottom: 15px;">
        <?= $lang === 'en' ? 'Total records:' : 'Всего записей:' ?> 
        <strong><?= $total ?></strong>
    </p>
    
    <form method="POST" action="/stats">
        <button type="submit" style="margin-top: 10px;">
            <?= $lang === 'en' ? 'Generate 60 fixtures' : 'Сгенерировать 60 фикстур' ?>
        </button>
    </form>
</div>

<?php if ($total > 0): ?>
<div class="card" style="max-width: 800px; margin: 20px auto;">
    <legend><?= $lang === 'en' ? 'Charts' : 'Графики' ?></legend>
    
    <h3>1. <?= $lang === 'en' ? 'Amounts by category' : 'Суммы по категориям' ?></h3>
    <img src="/stats?chart=bar&t=<?= time() ?>" alt="Bar" style="max-width:100%; border-radius:8px;">
    
    <h3 style="margin-top:20px;">2. <?= $lang === 'en' ? 'Monthly dynamics' : 'Динамика по месяцам' ?></h3>
    <img src="/stats?chart=line&t=<?= time() ?>" alt="Line" style="max-width:100%; border-radius:8px;">
    
    <h3 style="margin-top:20px;">3. <?= $lang === 'en' ? 'Cities' : 'Города' ?></h3>
    <img src="/stats?chart=pie&t=<?= time() ?>" alt="Pie" style="max-width:100%; border-radius:8px;">
</div>
<?php endif; ?>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/layout.php'; 
?>