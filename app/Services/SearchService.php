<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ItemRepository;

final class SearchService
{
    public function __construct(private readonly ItemRepository $items)
    {
    }

    public function search(string $query, array $filters, string $lang, int $limit = 24, int $page = 1): array
    {
        $offset = ($page - 1) * $limit;
        $filters['query'] = $query;

        return $this->items->search($filters, $lang, $limit, $offset);
    }
}
