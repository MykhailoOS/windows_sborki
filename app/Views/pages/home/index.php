<section class="hero-section container-xl py-5">
    <div class="row g-4 align-items-stretch">
        <div class="col-lg-8">
            <div class="hero-slider" data-slider>
                <?php foreach ($slider as $slide): ?>
                    <article class="hero-slide" style="background-image: url('<?= e($slide['image']) ?>')">
                        <div class="hero-overlay"></div>
                        <div class="hero-content">
                            <h1 class="hero-title"><?= e($slide['title']) ?></h1>
                            <p class="hero-subtitle"><?= e($slide['subtitle']) ?></p>
                            <a class="btn btn-primary btn-lg" href="<?= e($slide['link']) ?>">
                                <?= e($slide['button']) ?>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
                <div class="hero-dots" data-slider-dots></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="forum-widget card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h2 class="h5 mb-0">Мини-форум</h2>
                        <a href="<?= lang_path('community') ?>" class="link-light">Все темы</a>
                    </div>
                    <div class="forum-thread skeleton shimmer"></div>
                    <div class="forum-thread skeleton shimmer"></div>
                    <div class="forum-thread skeleton shimmer"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="featured-section container-xl py-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="section-title">Лучшие сборки недели</h2>
        <a class="link-light" href="<?= lang_path('catalog?sort=top') ?>">Смотреть все</a>
    </div>
    <div class="row g-4">
        <?php foreach ($featured as $item): ?>
            <div class="col-12 col-md-6 col-xl-3">
                <?php include __DIR__.'/../../partials/product-card.php'; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="categories-section container-xl py-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="section-title">Категории</h2>
        <a class="link-light" href="<?= lang_path('catalog') ?>">В каталог</a>
    </div>
    <div class="row g-3">
        <?php foreach ($categories as $category): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a class="category-card" href="<?= lang_path('catalog/'.$category['slug']) ?>">
                    <span class="category-title"><?= e($category['title']) ?></span>
                    <span class="category-arrow">→</span>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
