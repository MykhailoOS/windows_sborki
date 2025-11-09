<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class UserRepository
{
    public function __construct(private readonly ?PDO $pdo = null)
    {
    }

    private function connection(): PDO
    {
        return $this->pdo ?? Database::connection();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->connection()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function findByDisplayName(string $displayName): ?array
    {
        $stmt = $this->connection()->prepare(
            "SELECT u.*, up.avatar_path, up.device_info, up.bio
             FROM users u
             LEFT JOIN user_profiles up ON up.user_id = u.id
             WHERE u.display_name = :display_name"
        );
        $stmt->execute(['display_name' => $displayName]);
        $user = $stmt->fetch();

        return $user ?: null;
    }
}
