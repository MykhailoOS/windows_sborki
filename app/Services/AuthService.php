<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\UserRepository;

final class AuthService
{
    private ?array $user = null;

    public function __construct(private readonly UserRepository $users)
    {
        $this->user = $_SESSION['user'] ?? null;
    }

    public function attempt(string $email, string $password): bool
    {
        $user = $this->users->findByEmail($email);
        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $user['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            // TODO: persist hash update
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'display_name' => $user['display_name'],
            'role' => $user['role'],
        ];
        $this->user = $_SESSION['user'];

        return true;
    }

    public function user(): ?array
    {
        return $this->user;
    }

    public function check(): bool
    {
        return $this->user !== null;
    }

    public function hasRole(string ...$roles): bool
    {
        if (!$this->user) {
            return false;
        }

        return in_array($this->user['role'], $roles, true);
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        $this->user = null;
    }
}
