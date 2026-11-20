<?php

return [

    'required' => 'Поле :attribute обязательно для заполнения',
    'email' => 'Некорректный email',
    'unique' => 'Поле :attribute уже занято',
    'exists' => 'Выбранное значение для :attribute не существует',
    'min' => [
        'string' => 'Поле :attribute: минимум :min символов',
    ],
    'max' => [
        'string' => 'Поле :attribute: максимум :max символов',
    ],
    'confirmed' => 'Пароли не совпадают',
    'regex' => 'Недопустимые символы',

    'attributes' => [
        'name' => 'имя',
        'email' => 'почта',
        'password' => 'пароль',
    ],

];
