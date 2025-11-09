<?php

declare(strict_types=1);

namespace App\Api;

use App\Core\Request;
use App\Services\I18nService;

final class CommentsApi
{
    private I18nService $i18n;

    public function __construct(private readonly string $lang, private readonly Request $request)
    {
        $this->i18n = new I18nService($lang);
    }

    public function dispatch(string $method): void
    {
        return match ($method) {
            'GET' => $this->index(),
            'POST' => $this->store(),
            default => $this->methodNotAllowed(),
        };
    }

    private function index(): void
    {
        header('Content-Type: application/json');
        echo json_encode([
            'data' => [
                [
                    'id' => 10,
                    'user' => 'Guest',
                    'body' => 'Live comments API placeholder.',
                    'created_at' => date(DATE_ATOM),
                ],
            ],
        ], JSON_THROW_ON_ERROR);
    }

    private function store(): void
    {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'ok',
            'message' => $this->i18n->t('comments.submitted'),
        ], JSON_THROW_ON_ERROR);
    }

    private function methodNotAllowed(): void
    {
        http_response_code(405);
        header('Allow: GET, POST');
    }
}
