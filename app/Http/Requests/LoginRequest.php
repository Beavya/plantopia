<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Введите почту',
            'email.email' => 'Введите корректный адрес почты',
            'email.max' => 'Почта не должна превышать 255 символов',
            'password.required' => 'Введите пароль',
            'password.max' => 'Пароль не должен превышать 255 символов',
        ];
    }

    public function attributes(): array
    {
        return [
            'email' => 'почта',
            'password' => 'пароль',
        ];
    }
}
