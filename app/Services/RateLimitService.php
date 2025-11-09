<?php

declare(strict_types=1);

namespace App\Services;

final class RateLimitService
{
    public function __construct(private readonly string $action)
    {
    }

    public function tooManyAttempts(string $identifier): bool
    {
        // Placeholder for production-ready rate limiting implementation.
        return false;
    }

    public function hit(string $identifier): void
    {
        // Persist attempt metrics.
    }
}
