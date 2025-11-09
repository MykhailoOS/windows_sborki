<section class="container-xl py-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="profile-card card">
                <div class="card-body text-center">
                    <div class="profile-avatar">
                        <span><?= strtoupper($profile['display_name'][0] ?? 'U') ?></span>
                    </div>
                    <h1 class="h4 mt-3 mb-1"><?= e($profile['display_name']) ?></h1>
                    <div class="text-muted mb-3">Роль: <?= e($profile['role'] ?? 'user') ?></div>
                    <p class="text-muted mb-0">Устройства: <?= e($profile['device_info'] ?? '—') ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">О пользователе</h2>
                    <p><?= nl2br(e($profile['bio'] ?? 'Пользователь ещё не заполнил профиль.')) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
