<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UserRepository;
use App\Services\SeoService;

final class ProfileController extends BaseController
{
    public function show(?string $name): void
    {
        if (!$name) {
            http_response_code(404);
            $this->render('errors/404.php');
            return;
        }

        try {
            $user = (new UserRepository())->findByDisplayName($name);
        } catch (\Throwable $e) {
            $user = null;
        }

        if (!$user) {
            $user = $this->mockProfile($name);
        }

        $meta = SeoService::defaultMeta();
        $meta['title'] = $user['display_name'].' — профиль на JustWindows';
        $meta['description'] = strip_tags((string) ($user['bio'] ?? '')) ?: 'Профиль участника JustWindows';
        $meta['canonical'] = SeoService::canonicalUrl($this->lang.'/profile/'.$user['display_name']);

        $this->render('pages/profile/show.php', [
            'meta' => $meta,
            'profile' => $user,
        ]);
    }

    private function mockProfile(string $name): array
    {
        return [
            'display_name' => ucfirst(str_replace('-', ' ', $name)),
            'role' => 'user',
            'avatar_path' => null,
            'device_info' => 'Windows 11 Pro • MacBook Air M3',
            'bio' => 'Энтузиаст Windows-сборок, публикую и тестирую билд-пакеты для комьюнити JustWindows.',
        ];
    }
}
