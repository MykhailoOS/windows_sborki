<?php

declare(strict_types=1);

namespace App\Services;

final class Mailer
{
    public function sendVerification(string $email, string $token): void
    {
        // Hook PHPMailer or any SMTP provider here.
    }
}
