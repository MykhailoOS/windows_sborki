<?php

declare(strict_types=1);

namespace App\Api;

use App\Core\Request;

final class CommentsStream
{
    public function __construct(private readonly string $lang, private readonly Request $request)
    {
    }

    public function stream(): void
    {
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');

        $comment = [
            'id' => random_int(100, 999),
            'body' => 'SSE placeholder for live comments.',
            'created_at' => date(DATE_ATOM),
        ];

        echo 'event: comment'."\n";
        echo 'data: '.json_encode($comment, JSON_THROW_ON_ERROR)."\n\n";
        flush();
    }
}
