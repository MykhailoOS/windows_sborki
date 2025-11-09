<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class CommentRepository
{
    public function __construct(private readonly ?PDO $pdo = null)
    {
    }

    private function connection(): PDO
    {
        return $this->pdo ?? Database::connection();
    }

    public function latestForItem(int $itemId, int $limit = 20): array
    {
        $stmt = $this->connection()->prepare(
            "SELECT c.id, c.body, c.parent_id, c.created_at, c.user_id, u.display_name, u.role, up.avatar_path
             FROM comments c
             JOIN users u ON u.id = c.user_id
             LEFT JOIN user_profiles up ON up.user_id = c.user_id
             WHERE c.item_id = :itemId AND c.is_deleted = 0
             ORDER BY c.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':itemId', $itemId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll() ?: [];
    }

    public function treeForItem(int $itemId): array
    {
        $stmt = $this->connection()->prepare(
            "SELECT c.*, u.display_name, u.role, up.avatar_path
             FROM comments c
             JOIN users u ON u.id = c.user_id
             LEFT JOIN user_profiles up ON up.user_id = c.user_id
             WHERE c.item_id = :itemId AND c.is_deleted = 0
             ORDER BY c.parent_id ASC, c.created_at ASC"
        );
        $stmt->bindValue(':itemId', $itemId, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll() ?: [];

        $byParent = [];
        foreach ($rows as $row) {
            $byParent[$row['parent_id'] ?: 0][] = $row;
        }

        return $this->buildTree($byParent, 0);
    }

    private function buildTree(array $grouped, int $parentId): array
    {
        $children = $grouped[$parentId] ?? [];
        foreach ($children as &$child) {
            $child['replies'] = $this->buildTree($grouped, (int) $child['id']);
        }

        return $children;
    }
}
