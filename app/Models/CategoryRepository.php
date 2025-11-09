<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class CategoryRepository
{
    public function __construct(private readonly ?PDO $pdo = null)
    {
    }

    private function connection(): PDO
    {
        return $this->pdo ?? Database::connection();
    }

    public function all(string $lang): array
    {
        $stmt = $this->connection()->prepare(
            "SELECT c.id, c.slug, c.sort, ct.title
             FROM categories c
             JOIN category_translations ct ON ct.category_id = c.id AND ct.lang = :lang
             ORDER BY c.sort ASC, ct.title ASC"
        );
        $stmt->execute(['lang' => $lang]);

        return $stmt->fetchAll() ?: [];
    }
}
