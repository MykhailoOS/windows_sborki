<?php

declare(strict_types=1);

namespace App\Core;

use App\Services\I18nService;

final class Localization
{
    private static string $current = 'ru';
    private static ?I18nService $service = null;

    private function __construct()
    {
    }

    public static function setCurrent(string $lang): void
    {
        $supported = Config::get('app.supported_langs', []);
        self::$current = in_array($lang, $supported, true)
            ? $lang
            : Config::get('app.default_lang', 'ru');
    }

    public static function current(): string
    {
        return self::$current;
    }

    public static function service(): I18nService
    {
        if (self::$service === null) {
            self::$service = new I18nService(self::$current);
        }

        return self::$service;
    }

    public static function resetService(): void
    {
        self::$service = null;
    }
}
