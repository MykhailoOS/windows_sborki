<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class ItemRepository
{
    public function __construct(private readonly ?PDO $pdo = null)
    {
    }

    private function connection(): PDO
    {
        return $this->pdo ?? Database::connection();
    }

    public function getFeatured(int $limit = 6, string $lang = 'ru'): array
    {
        $stmt = $this->connection()->prepare(
            "SELECT i.id, i.slug, i.os, i.architecture, i.rating, i.downloads, i.license, i.type,
                    t.title, t.short_desc
             FROM items i
             JOIN item_translations t ON t.item_id = i.id AND t.lang = :lang
             WHERE i.is_published = 1 AND i.published_at <= NOW()
             ORDER BY i.featured DESC, i.downloads DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':lang', $lang);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll() ?: [];
    }

    public function findBySlug(string $slug, string $lang): ?array
    {
        $stmt = $this->connection()->prepare(
            "SELECT i.*, t.title, t.short_desc, t.description, t.changelog, t.meta_title, t.meta_description,
                    t.system_requirements
             FROM items i
             JOIN item_translations t ON t.item_id = i.id AND t.lang = :lang
             WHERE i.slug = :slug AND i.is_published = 1"
        );
        $stmt->execute(compact('slug', 'lang'));
        $item = $stmt->fetch();

        if (!$item) {
            return null;
        }

        $item['versions'] = $this->getVersions((int) $item['id']);
        $item['tags'] = $this->getTags((int) $item['id'], $lang);
        $item['screenshots'] = $this->getScreenshots((int) $item['id']);

        return $item;
    }

    public function search(array $filters, string $lang, int $limit, int $offset): array
    {
        $conditions = ['i.is_published = 1'];
        $params = ['lang' => $lang];

        if (!empty($filters['os'])) {
            $conditions[] = 'i.os IN ('.implode(',', array_fill(0, count($filters['os']), '?')).')';
            $params = array_merge($params, $filters['os']);
        }
        if (!empty($filters['arch'])) {
            $conditions[] = 'i.architecture IN ('.implode(',', array_fill(0, count($filters['arch']), '?')).')';
            $params = array_merge($params, $filters['arch']);
        }
        if (!empty($filters['category'])) {
            $conditions[] = 'i.category_id = ?';
            $params[] = $filters['category'];
        }
        if (!empty($filters['license'])) {
            $conditions[] = 'i.license = ?';
            $params[] = $filters['license'];
        }
        if (!empty($filters['type'])) {
            $conditions[] = 'i.type = ?';
            $params[] = $filters['type'];
        }
        $sqlConditions = implode(' AND ', $conditions);

        $sql = "SELECT SQL_CALC_FOUND_ROWS i.id, i.slug, i.os, i.architecture, i.rating, i.downloads, i.license, i.type,
                        t.title, t.short_desc
                FROM items i
                JOIN item_translations t ON t.item_id = i.id AND t.lang = :lang
                WHERE {$sqlConditions}
                ORDER BY i.published_at DESC
                LIMIT :offset, :limit";

        $stmt = $this->connection()->prepare($sql);
        $index = 1;
        $stmt->bindValue(':lang', $lang);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);

        foreach ($params as $key => $value) {
            if (is_string($key)) {
                continue;
            }
            $stmt->bindValue($index, $value);
            $index++;
        }

        $stmt->execute();
        $items = $stmt->fetchAll() ?: [];

        $total = (int) $this->connection()->query('SELECT FOUND_ROWS()')->fetchColumn();

        return ['items' => $items, 'total' => $total];
    }

    private function getVersions(int $itemId): array
    {
        $stmt = $this->connection()->prepare(
            "SELECT v.*, GROUP_CONCAT(f.id) AS file_ids
             FROM item_versions v
             LEFT JOIN item_files f ON f.version_id = v.id AND f.is_active = 1
             WHERE v.item_id = :itemId
             GROUP BY v.id
             ORDER BY v.release_date DESC"
        );
        $stmt->bindValue(':itemId', $itemId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll() ?: [];
    }

    private function getTags(int $itemId, string $lang): array
    {
        $stmt = $this->connection()->prepare(
            "SELECT t.id, tt.title, t.slug
             FROM item_tags it
             JOIN tags t ON t.id = it.tag_id
             JOIN tag_translations tt ON tt.tag_id = t.id AND tt.lang = :lang
             WHERE it.item_id = :itemId"
        );
        $stmt->execute([
            'lang' => $lang,
            'itemId' => $itemId,
        ]);

        return $stmt->fetchAll() ?: [];
    }

    private function getScreenshots(int $itemId): array
    {
        $stmt = $this->connection()->prepare(
            "SELECT id, file_path, alt_text
             FROM item_screenshots
             WHERE item_id = :itemId
             ORDER BY sort_order ASC"
        );
        $stmt->bindValue(':itemId', $itemId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll() ?: [];
    }
}
