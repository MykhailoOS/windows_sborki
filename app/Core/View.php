<?php

declare(strict_types=1);

namespace App\Core;

use App\Services\SeoService;

final class View
{
    public static function render(string $template, array $data = []): string
    {
        $layout = $data['layout'] ?? 'layouts/main.php';
        $templatePath = __DIR__.'/../Views/'.ltrim($template, '/');
        $layoutPath = __DIR__.'/../Views/'.ltrim($layout, '/');

        if (!file_exists($templatePath)) {
            throw new \RuntimeException("View '{$template}' not found");
        }

        $meta = $data['meta'] ?? SeoService::defaultMeta();
        $hreflang = $data['hreflang'] ?? SeoService::hreflangLinks($data['canonical'] ?? null);
        $schema = $data['schema'] ?? [];

        $content = self::renderPartial($template, $data);

        if (!file_exists($layoutPath)) {
            return $content;
        }

        ob_start();
        $viewData = array_merge($data, compact('content', 'meta', 'hreflang', 'schema'));
        extract($viewData, EXTR_SKIP);
        include $layoutPath;
        return ob_get_clean() ?: '';
    }

    public static function renderPartial(string $template, array $data = []): string
    {
        $templatePath = __DIR__.'/../Views/'.ltrim($template, '/');
        if (!file_exists($templatePath)) {
            throw new \RuntimeException("View '{$template}' not found");
        }

        ob_start();
        extract($data, EXTR_SKIP);
        include $templatePath;
        return ob_get_clean() ?: '';
    }
}
