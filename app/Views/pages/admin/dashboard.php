<section class="container-fluid admin-panel py-5">
    <div class="row g-4">
        <div class="col-lg-3">
            <aside class="admin-sidebar card h-100">
                <div class="card-body">
                    <h2 class="h5 mb-4">Навигация</h2>
                    <nav class="nav flex-column gap-2">
                        <a class="nav-link<?= $section === 'dashboard' ? ' active' : '' ?>" href="<?= lang_path('admin') ?>"><i class="bi bi-grid"></i> Дашборд</a>
                        <a class="nav-link<?= $section === 'items' ? ' active' : '' ?>" href="<?= lang_path('admin/items') ?>"><i class="bi bi-layers"></i> Публикации</a>
                        <a class="nav-link<?= $section === 'categories' ? ' active' : '' ?>" href="<?= lang_path('admin/categories') ?>"><i class="bi bi-tags"></i> Категории</a>
                        <a class="nav-link<?= $section === 'comments' ? ' active' : '' ?>" href="<?= lang_path('admin/comments') ?>"><i class="bi bi-chat"></i> Комментарии</a>
                        <a class="nav-link<?= $section === 'banners' ? ' active' : '' ?>" href="<?= lang_path('admin/banners') ?>"><i class="bi bi-sliders"></i> Баннеры</a>
                        <a class="nav-link<?= $section === 'stats' ? ' active' : '' ?>" href="<?= lang_path('admin/stats') ?>"><i class="bi bi-graph-up"></i> Статистика</a>
                    </nav>
                </div>
            </aside>
        </div>
        <div class="col-lg-9">
            <div class="row g-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="metric-card card">
                        <div class="card-body">
                            <span class="metric-label">Публикации</span>
                            <span class="metric-value">128</span>
                            <span class="metric-trend text-success"><i class="bi bi-arrow-up"></i> +12%</span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="metric-card card">
                        <div class="card-body">
                            <span class="metric-label">Скачивания</span>
                            <span class="metric-value">84K</span>
                            <span class="metric-trend text-success"><i class="bi bi-arrow-up"></i> +8%</span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="metric-card card">
                        <div class="card-body">
                            <span class="metric-label">Комментарии</span>
                            <span class="metric-value">1.2K</span>
                            <span class="metric-trend text-danger"><i class="bi bi-arrow-down"></i> -3%</span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="metric-card card">
                        <div class="card-body">
                            <span class="metric-label">Пользователи</span>
                            <span class="metric-value">9.6K</span>
                            <span class="metric-trend text-success"><i class="bi bi-arrow-up"></i> +5%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mt-4">
                <div class="card-body">
                    <h3 class="h5 mb-3">План публикаций</h3>
                    <div class="table-responsive">
                        <table class="table table-dark align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Тип</th>
                                    <th>Статус</th>
                                    <th>Публикация</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Windows 11 Dev Insider</td>
                                    <td>Сборка</td>
                                    <td><span class="badge bg-warning text-dark">Запланировано</span></td>
                                    <td>2024-11-20 10:00</td>
                                    <td class="text-end"><button class="btn btn-sm btn-outline-light">Редактировать</button></td>
                                </tr>
                                <tr>
                                    <td>Parallels Desktop 19.2</td>
                                    <td>Программа</td>
                                    <td><span class="badge bg-success">Опубликовано</span></td>
                                    <td>2024-11-05 09:00</td>
                                    <td class="text-end"><button class="btn btn-sm btn-outline-light">Редактировать</button></td>
                                </tr>
                                <tr>
                                    <td>JustWindows Tools Pack</td>
                                    <td>Программа</td>
                                    <td><span class="badge bg-info">Черновик</span></td>
                                    <td>—</td>
                                    <td class="text-end"><button class="btn btn-sm btn-outline-light">Редактировать</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
