<?php
return [
    'app' => [
        'name' => 'JustWindows',
        'url' => 'https://justwindows.example.com',
        'default_lang' => 'ru',
        'supported_langs' => ['ru', 'uk', 'en', 'pl'],
        'timezone' => 'Europe/Moscow',
    ],
    'database' => [
        'driver' => 'mysql',
        'host' => getenv('DB_HOST') ?: 'sql308.infinityfree.com',
        'port' => (int)(getenv('DB_PORT') ?: 3306),
        'database' => getenv('DB_DATABASE') ?: 'if0_39948852_just_windows',
        'username' => getenv('DB_USERNAME') ?: 'if0_39948852',
        'password' => getenv('DB_PASSWORD') ?: 'MF10WtR86K8GIHA',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ],
    ],
    'cache' => [
        'driver' => 'filesystem',
        'path' => __DIR__.'/../storage/cache',
        'ttl' => 600,
    ],
    'security' => [
        'session_name' => 'jw_session',
        'csrf_token_key' => '_token',
        'rate_limits' => [
            'login' => ['attempts' => 5, 'interval' => 900],
            'comment' => ['attempts' => 10, 'interval' => 600],
            'download' => ['attempts' => 20, 'interval' => 60],
        ],
    ],
];
