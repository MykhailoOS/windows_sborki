<section class="item-hero container-xl py-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="item-cover skeleton shimmer"></div>
        </div>
        <div class="col-md-8">
            <nav class="breadcrumb mb-3" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= lang_path('/') ?>">Главная</a></li>
                    <li class="breadcrumb-item"><a href="<?= lang_path('catalog') ?>">Каталог</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($item['title']) ?></li>
                </ol>
            </nav>
            <h1 class="item-title mb-3"><?= e($item['title']) ?></h1>
            <div class="item-meta d-flex flex-wrap gap-3 mb-4">
                <span class="badge badge-windows"><?= e(strtoupper($item['os'])) ?></span>
                <span class="badge badge-arch"><?= e(strtoupper($item['architecture'] ?? 'x64')) ?></span>
                <span class="badge bg-outline-light">v<?= e($item['version'] ?? $item['latest_version'] ?? '1.0') ?></span>
                <span class="item-rating"><i class="bi bi-star-fill"></i> <?= number_format((float) ($item['rating'] ?? 0), 1) ?></span>
                <span class="item-downloads"><i class="bi bi-cloud-arrow-down"></i> <?= number_format((int) ($item['downloads'] ?? 0)) ?></span>
            </div>
            <p class="item-summary"><?= e($item['short_desc'] ?? '') ?></p>
            <div class="d-flex flex-wrap gap-3 mt-4">
                <a class="btn btn-primary btn-lg" href="<?= lang_path('download?file_id=1') ?>">Скачать</a>
                <button class="btn btn-outline-light btn-lg" type="button">Ченджлог</button>
            </div>
        </div>
    </div>
</section>

<section class="item-tabs container-xl pb-5">
    <ul class="nav nav-tabs" id="itemTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab">Описание</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="versions-tab" data-bs-toggle="tab" data-bs-target="#versions" type="button" role="tab">Версии</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="screens-tab" data-bs-toggle="tab" data-bs-target="#screens" type="button" role="tab">Скриншоты</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="requirements-tab" data-bs-toggle="tab" data-bs-target="#requirements" type="button" role="tab">Требования</button>
        </li>
    </ul>
    <div class="tab-content p-4 bg-dark-900 rounded-bottom-4" id="itemTabContent">
        <div class="tab-pane fade show active" id="description" role="tabpanel">
            <article class="item-description">
                <?= $item['description'] ?? '<p>Описание будет доступно после публикации.</p>' ?>
            </article>
            <div class="item-tags mt-4">
                <?php foreach ($item['tags'] ?? [] as $tag): ?>
                    <a class="badge rounded-pill bg-secondary" href="<?= lang_path('tag/'.($tag['slug'] ?? '')) ?>">#<?= e($tag['title'] ?? '') ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="tab-pane fade" id="versions" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-dark table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Версия</th>
                            <th>Билд</th>
                            <th>Дата релиза</th>
                            <th>Изменения</th>
                            <th class="text-end">Скачать</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($item['versions'] ?? [] as $version): ?>
                            <tr>
                                <td><?= e($version['version']) ?></td>
                                <td><?= e($version['build_number'] ?? '—') ?></td>
                                <td><?= e($version['release_date'] ?? '—') ?></td>
                                <td><?= e($version['changelog'] ?? '—') ?></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-light" href="<?= lang_path('download?file_id=1') ?>">Скачать</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="screens" role="tabpanel">
            <div class="row g-3">
                <?php foreach ($item['screenshots'] ?? [] as $shot): ?>
                    <div class="col-6 col-md-4">
                        <a class="screenshot" href="<?= e($shot) ?>" data-lightbox>
                            <img src="<?= e($shot) ?>" alt="Screenshot" loading="lazy" class="img-fluid rounded-3">
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="tab-pane fade" id="requirements" role="tabpanel">
            <p>Минимальные требования уточняются.</p>
        </div>
    </div>
</section>

<section class="container-xl pb-5">
    <div class="comments" data-comments>
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="h4 mb-0">Комментарии</h2>
            <button class="btn btn-outline-light btn-sm" type="button">Подписаться</button>
        </div>
        <div class="comment-form card mb-4">
            <div class="card-body">
                <form method="post" action="<?= lang_path('api/comments') ?>">
                    <?= csrf_field() ?>
                    <textarea class="form-control mb-3" name="body" rows="4" placeholder="Оставьте свой отзыв"></textarea>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">Live обновления активны.</div>
                        <button class="btn btn-primary" type="submit">Отправить</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="comment-list">
            <?php $renderComment = function ($comment, $level = 0) use (&$renderComment) { ?>
                <div class="comment" style="margin-left: <?= $level * 24 ?>px">
                    <div class="comment-avatar">
                        <div class="avatar-initials"><?= strtoupper($comment['display_name'][0] ?? 'U') ?></div>
                    </div>
                    <div class="comment-body">
                        <div class="comment-meta">
                            <span class="comment-author"><?= e($comment['display_name'] ?? 'User') ?></span>
                            <?php if (($comment['role'] ?? '') === 'admin'): ?>
                                <span class="badge bg-danger-subtle text-danger">admin</span>
                            <?php elseif (($comment['role'] ?? '') === 'moderator'): ?>
                                <span class="badge bg-info-subtle text-info">mod</span>
                            <?php endif; ?>
                            <span class="comment-time text-muted small"><?= e($comment['created_at'] ?? '') ?></span>
                        </div>
                        <div class="comment-text">
                            <?= nl2br(e($comment['body'] ?? '')) ?>
                        </div>
                        <div class="comment-actions">
                            <button class="btn btn-sm btn-link" type="button">Ответить</button>
                            <button class="btn btn-sm btn-link" type="button">Пожаловаться</button>
                        </div>
                        <?php if (!empty($comment['replies'])): ?>
                            <div class="comment-replies">
                                <?php foreach ($comment['replies'] as $reply): ?>
                                    <?= $renderComment($reply, $level + 1) ?>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php }; ?>
            <?php foreach ($comments as $comment): ?>
                <?= $renderComment($comment, 0) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
