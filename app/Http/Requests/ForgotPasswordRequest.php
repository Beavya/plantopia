<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255', 'exists:users,email'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Введите почту',
            'email.email' => 'Введите корректный адрес почты',
            'email.exists' => 'Пользователь с такой почтой не найден',
            'email.max' => 'Почта не должна превышать 255 символов',
        ];
    }

    public function attributes(): array
    {
        return [
            'email' => 'почта',
        ];
    }
}
