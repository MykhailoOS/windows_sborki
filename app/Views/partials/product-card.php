<?php
$osMap = [
    'windows' => ['label' => 'Windows', 'class' => 'badge-windows'],
    'macos' => ['label' => 'macOS', 'class' => 'badge-macos'],
    'linux' => ['label' => 'Linux', 'class' => 'badge-linux'],
    'cross' => ['label' => 'Cross-platform', 'class' => 'badge-cross'],
];
$os = $item['os'] ?? 'windows';
$badge = $osMap[$os] ?? $osMap['windows'];
?>
<div class="product-card h-100">
    <div class="product-cover skeleton shimmer"></div>
    <div class="product-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge <?= e($badge['class']) ?>"><?= e($badge['label']) ?></span>
            <span class="badge badge-arch"><?= strtoupper(e($item['architecture'] ?? 'x64')) ?></span>
        </div>
        <h3 class="product-title">
            <a href="<?= lang_path('item/'.$item['slug']) ?>"><?= e($item['title']) ?></a>
        </h3>
        <p class="product-description">
            <?= e($item['short_desc'] ?? '') ?>
        </p>
        <div class="product-meta d-flex align-items-center justify-content-between">
            <span class="product-rating">
                <i class="bi bi-star-fill"></i>
                <?= number_format((float) ($item['rating'] ?? 0), 1) ?>
            </span>
            <span class="product-downloads">
                <i class="bi bi-cloud-arrow-down"></i>
                <?= number_format((int) ($item['downloads'] ?? 0)) ?>
            </span>
        </div>
        <a class="btn btn-outline-light w-100 mt-3" href="<?= lang_path('item/'.$item['slug']) ?>">Подробнее</a>
    </div>
</div>
