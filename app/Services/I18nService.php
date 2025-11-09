<?php

declare(strict_types=1);

namespace App\Services;

final class I18nService
{
    private array $dictionary = [];
    private array $fallbackDictionary = [];

    public function __construct(private readonly string $lang)
    {
        $this->dictionary = $this->load($lang);
        if ($lang !== 'ru') {
            $this->fallbackDictionary = $this->load('ru');
        }
    }

    public function t(string $key, array $replace = []): string
    {
        $value = $this->dictionary[$key] ?? $this->fallbackDictionary[$key] ?? $key;

        foreach ($replace as $needle => $replacement) {
            $value = str_replace('{'.$needle.'}', (string) $replacement, $value);
        }

        return $value;
    }

    private function load(string $lang): array
    {
        $path = __DIR__.'/../../lang/'.$lang.'.json';
        if (!file_exists($path)) {
            return [];
        }

        $content = file_get_contents($path);
        if ($content === false) {
            return [];
        }

        $decoded = json_decode($content, true);
        return is_array($decoded) ? $this->flatten($decoded) : [];
    }

    private function flatten(array $array, string $prefix = ''): array
    {
        $result = [];
        foreach ($array as $key => $value) {
            $fullKey = $prefix === '' ? (string) $key : $prefix.'.'.$key;
            if (is_array($value)) {
                $result += $this->flatten($value, $fullKey);
            } else {
                $result[$fullKey] = (string) $value;
            }
        }

        return $result;
    }
}
