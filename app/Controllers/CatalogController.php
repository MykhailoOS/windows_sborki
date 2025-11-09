<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoryRepository;
use App\Models\ItemRepository;
use App\Services\SeoService;

final class CatalogController extends BaseController
{
    public function handle(string $path): void
    {
        $query = $this->request->query();
        $page = max(1, (int) ($query['page'] ?? 1));
        $limit = 24;
        $filters = $this->buildFilters($query, $path);

        try {
            $repository = new ItemRepository();
            $result = $repository->search($filters, $this->lang, $limit, ($page - 1) * $limit);
            $items = $result['items'];
            $total = $result['total'];
        } catch (\Throwable $e) {
            $items = $this->mockItems();
            $total = count($items);
        }

        $categories = $this->loadCategories();
        $meta = SeoService::defaultMeta();
        $meta['title'] = 'Каталог программ и сборок — JustWindows';
        $meta['description'] = 'Фильтры по ОС, архитектуре, лицензии и тегам. Каталог сборок Windows и программ для macOS.';

        $this->render('pages/catalog/index.php', [
            'meta' => $meta,
            'items' => $items,
            'categories' => $categories,
            'filters' => $filters,
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
        ]);
    }

    private function buildFilters(array $query, string $path): array
    {
        $filters = [
            'os' => isset($query['os']) ? (array) $query['os'] : [],
            'arch' => isset($query['arch']) ? (array) $query['arch'] : [],
            'license' => $query['license'] ?? null,
            'type' => $query['type'] ?? null,
            'category' => $query['category'] ?? null,
            'sort' => $query['sort'] ?? 'popular',
            'query' => $query['q'] ?? '',
        ];

        if (str_starts_with($path, '/catalog/')) {
            $slug = substr($path, strlen('/catalog/'));
            if ($slug !== '') {
                $filters['category_slug'] = $slug;
            }
        }

        return $filters;
    }

    private function loadCategories(): array
    {
        try {
            return (new CategoryRepository())->all($this->lang);
        } catch (\Throwable $e) {
            return [
                ['id' => 1, 'slug' => 'windows-builds', 'title' => 'Сборки Windows'],
                ['id' => 2, 'slug' => 'macos', 'title' => 'Программы для macOS'],
                ['id' => 3, 'slug' => 'utilities', 'title' => 'Утилиты'],
            ];
        }
    }

    private function mockItems(): array
    {
        return [
            [
                'slug' => 'windows-11-lite',
                'title' => 'Windows 11 Lite',
                'short_desc' => 'Облегчённая сборка Windows 11 для слабых устройств.',
                'os' => 'windows',
                'architecture' => 'x64',
                'rating' => 4.6,
                'downloads' => 9321,
                'license' => 'free',
                'type' => 'build',
            ],
            [
                'slug' => 'parallels-desktop-19',
                'title' => 'Parallels Desktop 19',
                'short_desc' => 'Лучший способ запускать Windows на Mac.',
                'os' => 'macos',
                'architecture' => 'universal',
                'rating' => 4.8,
                'downloads' => 12854,
                'license' => 'commercial',
                'type' => 'program',
            ],
            [
                'slug' => 'just-tools',
                'title' => 'Just Tools Pack',
                'short_desc' => 'Набор must-have программ для новой системы.',
                'os' => 'cross',
                'architecture' => 'x64',
                'rating' => 4.5,
                'downloads' => 5230,
                'license' => 'opensource',
                'type' => 'program',
            ],
        ];
    }
}
