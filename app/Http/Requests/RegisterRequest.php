<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'regex:/^[a-zA-Z0-9]+$/', 'max:255', 'unique:users,name'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'regex:/^[a-zA-Z0-9!@#$%^&*]+$/', 'min:6', 'max:255', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Поле имя обязательно для заполнения',
            'name.regex' => 'Имя может содержать только латинские буквы и цифры',
            'name.unique' => 'Пользователь с таким именем уже существует',
            'name.max' => 'Имя не должно превышать 255 символов',
            'email.required' => 'Поле почта обязательно для заполнения',
            'email.email' => 'Введите корректный адрес почты',
            'email.unique' => 'Пользователь с такой почтой уже зарегистрирован',
            'email.max' => 'Почта не должна превышать 255 символов',
            'password.required' => 'Поле пароль обязательно для заполнения',
            'password.regex' => 'Пароль содержит недопустимые символы',
            'password.min' => 'Пароль должен содержать минимум 6 символов',
            'password.confirmed' => 'Пароли не совпадают',
            'password.max' => 'Пароль не должен превышать 255 символов',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'имя',
            'email' => 'почта',
            'password' => 'пароль',
        ];
    }
}
