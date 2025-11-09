<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CommentRepository;
use App\Models\ItemRepository;
use App\Services\SeoService;

final class ItemController extends BaseController
{
    public function show(?string $slug): void
    {
        if (!$slug) {
            http_response_code(404);
            $this->render('errors/404.php');
            return;
        }

        try {
            $item = (new ItemRepository())->findBySlug($slug, $this->lang);
        } catch (\Throwable $e) {
            $item = null;
        }

        if (!$item) {
            $item = $this->mockItem($slug);
        }

        $comments = $this->loadComments((int) ($item['id'] ?? 0));

        $meta = SeoService::defaultMeta();
        $meta['title'] = $item['meta_title'] ?? ($item['title'].' — JustWindows');
        $meta['description'] = $item['meta_description'] ?? ($item['short_desc'] ?? '');
        $meta['canonical'] = SeoService::canonicalUrl($this->lang.'/item/'.$item['slug']);

        $schema = [
            SeoService::softwareSchema($item),
            SeoService::breadcrumbs([
                ['label' => 'JustWindows', 'url' => SeoService::canonicalUrl($this->lang.'/')],
                ['label' => 'Каталог', 'url' => SeoService::canonicalUrl($this->lang.'/catalog')],
                ['label' => $item['title'], 'url' => SeoService::canonicalUrl($this->lang.'/item/'.$item['slug'])],
            ]),
        ];

        $this->render('pages/item/show.php', [
            'meta' => $meta,
            'item' => $item,
            'comments' => $comments,
            'schema' => $schema,
        ]);
    }

    private function loadComments(int $itemId): array
    {
        if ($itemId === 0) {
            return $this->mockComments();
        }

        try {
            return (new CommentRepository())->treeForItem($itemId);
        } catch (\Throwable $e) {
            return $this->mockComments();
        }
    }

    private function mockItem(string $slug): array
    {
        return [
            'id' => 0,
            'slug' => $slug,
            'title' => 'Windows 11 Pro 23H2',
            'short_desc' => 'Оптимизированная сборка Windows 11 с повышенной безопасностью и поддержкой ARM.',
            'description' => '<p>Эта сборка включает предустановленные драйверы и оптимизации для современных устройств.</p>',
            'changelog' => '<ul><li>Обновлены пакеты безопасности</li><li>Добавлен новый установщик</li></ul>',
            'os' => 'windows',
            'architecture' => 'x64',
            'license' => 'commercial',
            'rating' => 4.9,
            'downloads' => 18234,
            'type' => 'build',
            'version' => '23H2',
            'versions' => [
                [
                    'version' => '23H2',
                    'build_number' => '22631.2506',
                    'release_date' => '2024-09-01',
                    'changelog' => 'Исправлены уязвимости Edge, улучшена безопасность.',
                    'files' => [
                        ['file_name' => 'Win11_23H2.iso', 'size' => '5.2 GB'],
                    ],
                ],
                [
                    'version' => '23H1',
                    'build_number' => '22621.1992',
                    'release_date' => '2024-03-15',
                    'changelog' => 'Новые темы оформления, повышена стабильность.',
                    'files' => [
                        ['file_name' => 'Win11_23H1.iso', 'size' => '4.8 GB'],
                    ],
                ],
            ],
            'tags' => [
                ['title' => 'Windows 11'],
                ['title' => 'x64'],
                ['title' => 'ARM'],
            ],
            'screenshots' => [
                asset('assets/img/placeholders/screenshot1.svg'),
                asset('assets/img/placeholders/screenshot2.svg'),
            ],
        ];
    }

    private function mockComments(): array
    {
        return [
            [
                'id' => 1,
                'user_id' => 1,
                'display_name' => 'Alex Windows',
                'role' => 'admin',
                'avatar_path' => null,
                'body' => 'Обновление вышло очень стабильным, уже протестировали на нескольких рабочих станциях.',
                'created_at' => '2024-10-15 12:03:00',
                'replies' => [
                    [
                        'id' => 2,
                        'user_id' => 3,
                        'display_name' => 'Olga Pro',
                        'role' => 'user',
                        'avatar_path' => null,
                        'body' => 'Согласна, работает отлично! А как насчёт ARM версии?',
                        'created_at' => '2024-10-15 13:10:00',
                        'replies' => [],
                    ],
                ],
            ],
            [
                'id' => 3,
                'user_id' => 5,
                'display_name' => 'TechMod',
                'role' => 'moderator',
                'avatar_path' => null,
                'body' => 'Добавлены зеркала для скачивания, проверяйте доступность в админке.',
                'created_at' => '2024-10-16 09:45:00',
                'replies' => [],
            ],
        ];
    }
}
