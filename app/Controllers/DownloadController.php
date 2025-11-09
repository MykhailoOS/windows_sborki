<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\RateLimitService;

final class DownloadController extends BaseController
{
    public function serve(array $query): void
    {
        $fileId = (int) ($query['file_id'] ?? 0);
        if ($fileId <= 0) {
            http_response_code(400);
            echo 'Invalid file identifier';
            return;
        }

        $rateLimiter = new RateLimitService('download');
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if ($rateLimiter->tooManyAttempts($ip)) {
            http_response_code(429);
            echo 'Too many download requests';
            return;
        }
        $rateLimiter->hit($ip);

        // TODO: load file info from repository.
        $filePath = realpath(__DIR__.'/../../storage/files/dummy.bin');
        if (!$filePath || !str_starts_with($filePath, realpath(__DIR__.'/../../storage/files'))) {
            http_response_code(404);
            echo 'File not found';
            return;
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="download.bin"');
        header('X-Content-Type-Options: nosniff');

        readfile($filePath);
    }
}
