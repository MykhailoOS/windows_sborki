<?php use App\Core\Config; ?>
<header class="app-header py-3">
    <div class="container-xl d-flex align-items-center justify-content-between gap-3">
        <a class="brand d-flex align-items-center gap-2" href="<?= lang_path('/') ?>" aria-label="JustWindows home">
            <span class="brand-logo">JW</span>
            <div class="brand-text">
                <span class="brand-name">JustWindows</span>
                <span class="brand-tagline">Windows &amp; macOS catalog</span>
            </div>
        </a>
        <form class="search-form d-none d-md-flex" action="<?= lang_path('search') ?>" method="get">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" name="q" placeholder="<?= e($i18n->t('nav.search_placeholder')) ?>" value="<?= e($_GET['q'] ?? '') ?>" aria-label="Search">
            </div>
        </form>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-light d-md-none" type="button" data-toggle-mobile-nav aria-label="Toggle navigation">
                <span class="burger-line"></span>
                <span class="burger-line"></span>
                <span class="burger-line"></span>
            </button>
            <div class="lang-switch dropdown">
                <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?= strtoupper(current_lang()) ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                    <?php foreach (Config::get('app.supported_langs', []) as $code): ?>
                        <li>
                            <a class="dropdown-item" href="<?= lang_path(current_uri_without_lang(), $code) ?>" hreflang="<?= e($code) ?>">
                                <?= strtoupper($code) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <a class="btn btn-primary btn-sm" href="<?= lang_path('auth/login') ?>">
                <?= e($i18n->t('nav.login')) ?>
            </a>
        </div>
    </div>
    <div class="mobile-nav" data-mobile-nav>
        <div class="mobile-nav-content">
            <a class="mobile-nav-item" href="<?= lang_path('/') ?>">Home</a>
            <a class="mobile-nav-item" href="<?= lang_path('catalog') ?>">Catalog</a>
            <a class="mobile-nav-item" href="<?= lang_path('catalog?os=windows') ?>">Windows</a>
            <a class="mobile-nav-item" href="<?= lang_path('catalog?os=macos') ?>">macOS</a>
            <a class="mobile-nav-item" href="<?= lang_path('admin') ?>">Admin</a>
        </div>
    </div>
</header>
