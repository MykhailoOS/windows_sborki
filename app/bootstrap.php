<?php
declare(strict_types=1);

use App\Core\Config;

require __DIR__.'/helpers.php';

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));
        $file = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
});

$configPath = __DIR__.'/../config/app.php';
if (file_exists($configPath)) {
    Config::init(require $configPath);
}

date_default_timezone_set(Config::get('app.timezone', 'UTC'));
