<?php
declare(strict_types=1);

use App\Core\Config;
use App\Core\Localization;

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = getenv($key);
        return $value === false ? $default : $value;
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        return Config::get($key, $default);
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        $path = ltrim($path, '/');
        return '/public/'.$path;
    }
}

if (!function_exists('url')) {
    function url(string $path = '/', ?string $lang = null): string
    {
        $base = rtrim((string) config('app.url', ''), '/');
        $lang = $lang ?? Localization::current();
        $path = '/'.ltrim($path, '/');
        return $base.'/'.trim($lang, '/').$path;
    }
}

if (!function_exists('lang_path')) {
    function lang_path(string $path = '/', ?string $lang = null): string
    {
        $lang = $lang ?? Localization::current();
        $path = '/'.ltrim($path, '/');
        return '/'.$lang.($path === '/' ? '' : $path);
    }
}

if (!function_exists('current_lang')) {
    function current_lang(): string
    {
        return Localization::current();
    }
}

if (!function_exists('current_uri_without_lang')) {
    function current_uri_without_lang(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $segments = array_values(array_filter(explode('/', $path)));
        $supported = Config::get('app.supported_langs', []);
        if ($segments && in_array($segments[0], $supported, true)) {
            array_shift($segments);
        }
        $cleanPath = implode('/', $segments);
        $query = parse_url($uri, PHP_URL_QUERY);
        return ($cleanPath ? $cleanPath : '') . ($query ? '?'.$query : '');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        $token = csrf_token();
        $name = config('security.csrf_token_key', '_token');
        return '<input type="hidden" name="'.e($name).'" value="'.e($token).'">';
    }
}
