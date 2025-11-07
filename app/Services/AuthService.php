<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function register(array $data): array
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $token = Auth::login($user);

        return [
            'user'  => $user,
            'token' => $token
        ];
    }

    public function login(array $credentials): array|false
    {
        if (! $token = Auth::attempt($credentials)) {
            return false; // ✅ для теста login_fails()
        }

        return [
            'user'  => Auth::user(),
            'token' => $token
        ];
    }

    public function logout(User $user): void
    {
        Auth::logout(); // ✅ JWT токен инвалидируется автоматически
    }
}
