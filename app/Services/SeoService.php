<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Config;
use App\Core\Localization;

final class SeoService
{
    public static function defaultMeta(): array
    {
        $appName = Config::get('app.name', 'JustWindows');

        return [
            'title' => $appName,
            'description' => 'JustWindows — современный каталог сборок Windows и программ с поддержкой macOS и мультиязычностью.',
            'image' => asset('assets/img/og-default.svg'),
            'canonical' => self::canonicalUrl(),
        ];
    }

    public static function canonicalUrl(?string $path = null): string
    {
        $path = $path ?? Localization::current().'/';
        $base = rtrim((string) Config::get('app.url', ''), '/');
        return $base.'/'.ltrim($path, '/');
    }

    public static function hreflangLinks(?string $canonical = null): array
    {
        $base = rtrim((string) Config::get('app.url', ''), '/');
        $supported = Config::get('app.supported_langs', []);
        $path = parse_url($canonical ?? self::canonicalUrl(), PHP_URL_PATH) ?? '/';
        $segments = array_values(array_filter(explode('/', $path)));
        array_shift($segments); // remove current lang
        $suffix = implode('/', $segments);

        $links = [];
        foreach ($supported as $lang) {
            $links[$lang] = $base.'/'.$lang.($suffix ? '/'.$suffix : '/');
        }

        return $links;
    }

    public static function softwareSchema(array $item): array
    {
        $offers = [
            '@type' => 'Offer',
            'price' => $item['price'] ?? 0,
            'priceCurrency' => $item['currency'] ?? 'USD',
            'availability' => 'https://schema.org/InStock',
            'url' => self::canonicalUrl(Localization::current().'/item/'.$item['slug']),
        ];

        return [
            '@context' => 'https://schema.org',
            '@type' => $item['type'] === 'build' ? 'CreativeWork' : 'SoftwareApplication',
            'name' => $item['title'] ?? '',
            'description' => $item['short_desc'] ?? '',
            'applicationCategory' => $item['type'] === 'build' ? 'OperatingSystem' : 'SoftwareApplication',
            'operatingSystem' => $item['os'] ?? 'Windows',
            'softwareVersion' => $item['version'] ?? $item['latest_version'] ?? '',
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => $item['rating'] ?? 0,
                'ratingCount' => $item['rating_count'] ?? 0,
            ],
            'offers' => $offers,
        ];
    }

    public static function breadcrumbs(array $crumbs): array
    {
        $itemList = [];
        foreach ($crumbs as $position => $crumb) {
            $itemList[] = [
                '@type' => 'ListItem',
                'position' => $position + 1,
                'name' => $crumb['label'],
                'item' => $crumb['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $itemList,
        ];
    }
}
