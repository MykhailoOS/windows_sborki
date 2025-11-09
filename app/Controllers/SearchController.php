<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ItemRepository;
use App\Services\SearchService;
use App\Services\SeoService;

final class SearchController extends BaseController
{
    public function index(): void
    {
        $query = trim((string) ($this->request->query()['q'] ?? ''));
        $page = max(1, (int) ($this->request->query()['page'] ?? 1));
        $limit = 20;

        $service = new SearchService(new ItemRepository());
        try {
            $result = $service->search($query, [], $this->lang, $limit, $page);
            $items = $result['items'];
            $total = $result['total'];
        } catch (\Throwable $e) {
            $items = [];
            $total = 0;
        }

        $meta = SeoService::defaultMeta();
        $meta['title'] = 'Поиск — JustWindows';
        $meta['description'] = 'Умный поиск по всему каталогу JustWindows с подсветкой совпадений.';

        $this->render('pages/catalog/search.php', [
            'meta' => $meta,
            'query' => $query,
            'items' => $items,
            'total' => $total,
            'page' => $page,
        ]);
    }
}
