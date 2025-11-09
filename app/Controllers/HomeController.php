<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoryRepository;
use App\Models\ItemRepository;
use App\Services\SeoService;

final class HomeController extends BaseController
{
    public function index(): void
    {
        $slider = $this->mockSlider();
        [$featured, $categories] = $this->loadData();

        $meta = SeoService::defaultMeta();
        $meta['title'] = 'JustWindows — каталог сборок Windows и программ';
        $meta['description'] = 'Свежие сборки Windows, программы для Windows и macOS, рейтинги, комментарии и умный поиск.';

        $this->render('pages/home/index.php', [
            'meta' => $meta,
            'slider' => $slider,
            'featured' => $featured,
            'categories' => $categories,
        ]);
    }

    private function loadData(): array
    {
        try {
            $items = (new ItemRepository())->getFeatured(8, $this->lang);
            $categories = (new CategoryRepository())->all($this->lang);
        } catch (\Throwable $e) {
            $items = $this->mockItems();
            $categories = $this->mockCategories();
        }

        return [$items, $categories];
    }

    private function mockSlider(): array
    {
        return [
            [
                'title' => 'Windows 11 Pro 23H2',
                'subtitle' => 'Обновлённая сборка с ARM64 поддержкой и улучшенной безопасностью.',
                'button' => 'Скачать',
                'image' => asset('assets/img/banners/windows11.svg'),
                'link' => lang_path('item/windows-11-pro-23h2'),
            ],
            [
                'title' => 'macOS Sequoia Toolkit',
                'subtitle' => 'Лучшие инструменты для разработчиков и дизайнеров под macOS.',
                'button' => 'Открыть каталог',
                'image' => asset('assets/img/banners/macos.svg'),
                'link' => lang_path('catalog?os=macos'),
            ],
            [
                'title' => 'JustWindows Admin',
                'subtitle' => 'Планируйте публикации, следите за статистикой и модерируйте комментарии.',
                'button' => 'Перейти в админку',
                'image' => asset('assets/img/banners/admin.svg'),
                'link' => lang_path('admin'),
            ],
        ];
    }

    private function mockItems(): array
    {
        return [
            [
                'slug' => 'windows-11-pro-23h2',
                'title' => 'Windows 11 Pro 23H2',
                'short_desc' => 'Актуальная версия Windows 11 Pro с оптимизацией для x64 и ARM64.',
                'os' => 'windows',
                'architecture' => 'x64',
                'rating' => 4.9,
                'downloads' => 18234,
                'license' => 'commercial',
                'type' => 'build',
            ],
            [
                'slug' => 'just-bundle-dev-tools',
                'title' => 'Just Bundle Dev Tools',
                'short_desc' => 'Подборка лучших инструментов для разработчиков под Windows и macOS.',
                'os' => 'cross',
                'architecture' => 'x64',
                'rating' => 4.7,
                'downloads' => 14321,
                'license' => 'opensource',
                'type' => 'program',
            ],
            [
                'slug' => 'macos-design-kit',
                'title' => 'macOS Design Kit',
                'short_desc' => 'Набор приложений и шаблонов для дизайнеров под macOS.',
                'os' => 'macos',
                'architecture' => 'universal',
                'rating' => 4.8,
                'downloads' => 8210,
                'license' => 'trial',
                'type' => 'program',
            ],
        ];
    }

    private function mockCategories(): array
    {
        return [
            ['id' => 1, 'slug' => 'windows-builds', 'title' => 'Сборки Windows'],
            ['id' => 2, 'slug' => 'macos-apps', 'title' => 'Программы для macOS'],
            ['id' => 3, 'slug' => 'utilities', 'title' => 'Утилиты'],
        ];
    }
}
