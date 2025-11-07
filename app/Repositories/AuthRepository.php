<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Throwable;

readonly class AuthRepository
{

    public function __construct(private User $model)
    {
    }

    public function create(array $data): User
    {
        try {
            return $this->model->query()->create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
            ]);
        } catch (Throwable $e) {
            Log::error('Ошибка при создании пользователя', ['email' => $data['email'], 'error' => $e->getMessage()]);
            throw new \RuntimeException('Не удалось создать пользователя.');
        }
    }
}
