<?php

namespace App\DTO;

use App\Models\User;

class AuthResult
{
    public function __construct(
        private bool $isValid,
        private ?int $userId = null,
        private string $peranAkses = '',
        private string $sessionToken = '',
        private string $message = '',
        private ?User $user = null,
    ) {}

    public function isAuthorized(): bool
    {
        return $this->isValid && $this->user !== null;
    }

    public function getRole(): string
    {
        return $this->peranAkses;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getSessionToken(): string
    {
        return $this->sessionToken;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }
}
