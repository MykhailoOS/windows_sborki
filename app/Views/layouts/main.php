<?php use App\Services\SeoService; ?>
<!DOCTYPE html>
<html lang="<?= e($lang ?? current_lang()) ?>" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($meta['title'] ?? config('app.name')) ?></title>
    <meta name="description" content="<?= e($meta['description'] ?? '') ?>">
    <meta name="keywords" content="windows, macos, builds, downloads, software catalog">
    <link rel="canonical" href="<?= e($meta['canonical'] ?? SeoService::canonicalUrl()) ?>">
    <?php foreach (($hreflang ?? []) as $code => $href): ?>
        <link rel="alternate" href="<?= e($href) ?>" hreflang="<?= e($code) ?>">
    <?php endforeach; ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($meta['title'] ?? '') ?>">
    <meta property="og:description" content="<?= e($meta['description'] ?? '') ?>">
    <meta property="og:url" content="<?= e($meta['canonical'] ?? '') ?>">
    <meta property="og:image" content="<?= e($meta['image'] ?? asset('assets/img/og-default.svg')) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($meta['title'] ?? '') ?>">
    <meta name="twitter:description" content="<?= e($meta['description'] ?? '') ?>">
    <meta name="twitter:image" content="<?= e($meta['image'] ?? asset('assets/img/og-default.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-sC0C6AIymFcpnSUsctNk6heAQ7Ez+KQEiC5EvhczHxVn9Yx8RJWb1x1o1tKTbm/F" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha384-SUW33jjXNMTvEihQ/HVbUaz2YsmiFjCwXTlzAIXazhbugzuDUFcPRl1BDpRPxF8F" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
    <?php if (!empty($schema)): ?>
        <?php foreach ($schema as $chunk): ?>
            <script type="application/ld+json"><?= json_encode($chunk, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
        <?php endforeach; ?>
    <?php endif; ?>
    <script>
        window.JustWindows = {
            lang: <?= json_encode(current_lang()) ?>,
            baseUrl: <?= json_encode(config('app.url')) ?>,
            basePath: <?= json_encode(lang_path('/')) ?>
        };
        window.lang_path = function (path) {
            path = path || '/';
            var normalized = path.replace(/^\/+/, '');
            return '/' + window.JustWindows.lang + '/' + normalized;
        };
    </script>
</head>
<body>
    <?php include __DIR__.'/../partials/header.php'; ?>
    <main id="app" class="main-container">
        <?= $content ?? '' ?>
    </main>
    <?php include __DIR__.'/../partials/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha384-v0CBlrKJt64h0cPgZQtNenE2no0RvrRZtGJPD7WvMAp4PlzyBbs6k8ZZrPmSu2HI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1O//DXe4xBpvyEukgqS0bkkCm1cW0XkyR3O6jwxKF1u9IiMaivGi99Z0eKCbFf8" crossorigin="anonymous"></script>
    <script src="<?= asset('assets/js/app.js') ?>"></script>
</body>
</html>
