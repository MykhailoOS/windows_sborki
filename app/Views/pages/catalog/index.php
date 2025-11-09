<section class="catalog container-xl py-5">
    <div class="d-flex flex-column flex-lg-row gap-4">
        <aside class="catalog-sidebar">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5 mb-4">Фильтры</h2>
                    <form class="catalog-filters" method="get">
                        <div class="mb-4">
                            <span class="filter-label">Операционная система</span>
                            <div class="d-grid gap-2">
                                <?php foreach (['windows' => 'Windows', 'macos' => 'macOS', 'linux' => 'Linux', 'cross' => 'Cross-platform'] as $code => $label): ?>
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="os[]" value="<?= e($code) ?>" <?= in_array($code, $filters['os'] ?? [], true) ? 'checked' : '' ?>>
                                        <span class="form-check-label"><?= e($label) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="mb-4">
                            <span class="filter-label">Архитектура</span>
                            <div class="d-grid gap-2">
                                <?php foreach (['x64' => 'x64', 'x86' => 'x86', 'arm64' => 'ARM64', 'universal' => 'Universal'] as $code => $label): ?>
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="arch[]" value="<?= e($code) ?>" <?= in_array($code, $filters['arch'] ?? [], true) ? 'checked' : '' ?>>
                                        <span class="form-check-label"><?= e($label) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="filter-label" for="license">Лицензия</label>
                            <select class="form-select" id="license" name="license">
                                <option value="">Любая</option>
                                <?php foreach (['free' => 'Free', 'opensource' => 'Open source', 'trial' => 'Trial', 'commercial' => 'Commercial'] as $code => $label): ?>
                                    <option value="<?= e($code) ?>" <?= ($filters['license'] ?? '') === $code ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="filter-label" for="category">Категория</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Все категории</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= e($category['id']) ?>" <?= (string) ($filters['category'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= e($category['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="filter-label" for="sort">Сортировка</label>
                            <select class="form-select" id="sort" name="sort">
                                <?php foreach (['popular' => 'Популярные', 'new' => 'Новые', 'rating' => 'По рейтингу'] as $code => $label): ?>
                                    <option value="<?= e($code) ?>" <?= ($filters['sort'] ?? 'popular') === $code ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Применить</button>
                    </form>
                </div>
            </div>
        </aside>
        <div class="catalog-results flex-grow-1">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                <h1 class="h4 mb-0">Каталог</h1>
                <form class="d-flex" method="get">
                    <input type="text" class="form-control" name="q" placeholder="Ключевое слово" value="<?= e($filters['query'] ?? '') ?>">
                    <button class="btn btn-outline-light ms-2" type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="row g-4">
                <?php foreach ($items as $item): ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <?php $item['architecture'] = $item['architecture'] ?? 'x64'; include __DIR__.'/../../partials/product-card.php'; ?>
                    </div>
                <?php endforeach; ?>
                <?php if (!$items): ?>
                    <div class="col-12">
                        <div class="empty-state text-center py-5">
                            <h2 class="h5">Ничего не найдено</h2>
                            <p class="text-muted">Попробуйте изменить параметры фильтра или запрос.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
