<?php

namespace App\Services;

use App\Mail\NewPasswordMail;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function register(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
    }

    public function login(array $credentials): void
    {
        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['Неверный email или пароль'],
                'password' => ['Неверный email или пароль'],
            ]);
        }
    }

    public function logout(): void
    {
        Auth::logout();
    }

    public function sendNewPassword(string $email): void
    {
        $user = User::where('email', $email)->firstOrFail();

        $newPassword = Str::random(10);
        $user->password = $newPassword;
        $user->save();

        Mail::to($user->email)->send(new NewPasswordMail($newPassword));
    }
}
