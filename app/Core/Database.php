<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $pdo = null;

    private function __construct()
    {
    }

    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $config = Config::get('database');
            if (!$config) {
                throw new \RuntimeException('Database configuration missing.');
            }

            $dsn = sprintf(
                '%s:host=%s;port=%d;dbname=%s;charset=%s',
                $config['driver'] ?? 'mysql',
                $config['host'],
                $config['port'] ?? 3306,
                $config['database'],
                $config['charset'] ?? 'utf8mb4'
            );

            try {
                self::$pdo = new PDO(
                    $dsn,
                    $config['username'] ?? '',
                    $config['password'] ?? '',
                    $config['options'] ?? []
                );
            } catch (PDOException $e) {
                throw new \RuntimeException('Database connection failed: '.$e->getMessage(), (int) $e->getCode(), $e);
            }
        }

        return self::$pdo;
    }
}
