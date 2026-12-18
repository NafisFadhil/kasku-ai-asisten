<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function findByChatId(string $chatId): ?User
    {
        return User::where('chat_id', $chatId)->first();
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', strtolower(trim($email)))->first();
    }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    public function save(User $user): bool
    {
        return $user->save();
    }
}
