<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\SeoService;

final class AdminController extends BaseController
{
    public function dispatch(string $path, string $method): void
    {
        // TODO: add authentication & authorization middleware
        $section = $this->detectSection($path);

        $meta = SeoService::defaultMeta();
        $meta['title'] = 'Админ-панель JustWindows';
        $meta['description'] = 'Управление публикациями, комментариями, баннерами и аналитикой.';

        $this->render('pages/admin/dashboard.php', [
            'meta' => $meta,
            'section' => $section,
        ]);
    }

    private function detectSection(string $path): string
    {
        return match (true) {
            str_starts_with($path, '/admin/items') => 'items',
            str_starts_with($path, '/admin/categories') => 'categories',
            str_starts_with($path, '/admin/tags') => 'tags',
            str_starts_with($path, '/admin/comments') => 'comments',
            str_starts_with($path, '/admin/banners') => 'banners',
            str_starts_with($path, '/admin/stats') => 'stats',
            default => 'dashboard',
        };
    }
}
