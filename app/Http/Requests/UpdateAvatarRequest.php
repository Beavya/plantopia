<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAvatarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'avatar_id' => ['required', 'integer', 'exists:avatars,avatar_id'],
        ];
    }

    public function messages(): array
    {
        return [
            'avatar_id.required' => 'Выберите аватар',
            'avatar_id.integer' => 'Идентификатор аватара должен быть числом',
            'avatar_id.exists' => 'Выбранный аватар не существует',
        ];
    }

    public function attributes(): array
    {
        return [
            'avatar_id' => 'аватар',
        ];
    }
}
