<section class="container-xl py-5">
    <h1 class="h3 mb-4">Результаты поиска</h1>
    <?php if ($query): ?>
        <p class="text-muted">Запрос: <strong><?= e($query) ?></strong> • Найдено: <?= (int) $total ?></p>
    <?php else: ?>
        <p class="text-muted">Введите запрос, чтобы начать поиск.</p>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($items as $item): ?>
            <div class="col-12 col-md-6 col-xl-4">
                <?php include __DIR__.'/../../partials/product-card.php'; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (!$items): ?>
        <div class="empty-state text-center py-5">
            <h2 class="h5">Ничего не найдено</h2>
            <p class="text-muted">Попробуйте изменить запрос или используйте фильтры каталога.</p>
        </div>
    <?php endif; ?>
</section>
