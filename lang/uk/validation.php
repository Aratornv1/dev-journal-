<?php

// Messages of the rules this project uses; other rules fall back to English
return [
    'boolean' => 'Поле «:attribute» має бути так або ні.',
    'confirmed' => 'Підтвердження поля «:attribute» не збігається.',
    'current_password' => 'Неправильний пароль.',
    'date' => 'Поле «:attribute» має бути датою.',
    'dimensions' => 'Картинка «:attribute» завелика за розмірами.',
    'email' => 'Введіть правильний email.',
    'enum' => 'Недопустиме значення поля «:attribute».',
    'exists' => 'Недопустиме значення поля «:attribute».',
    'file' => 'Поле «:attribute» має бути файлом.',
    'image' => 'Поле «:attribute» має бути картинкою.',
    'in' => 'Недопустиме значення поля «:attribute».',
    'integer' => 'Поле «:attribute» має бути цілим числом.',
    'max' => [
        'file' => 'Файл «:attribute» не може бути більшим за :max КБ.',
        'numeric' => 'Поле «:attribute» не може бути більшим за :max.',
        'string' => 'Поле «:attribute» не може бути довшим за :max символів.',
    ],
    'mimes' => 'Дозволені типи файлу: :values.',
    'min' => [
        'numeric' => 'Поле «:attribute» не може бути меншим за :min.',
        'string' => 'Поле «:attribute» має містити щонайменше :min символів.',
    ],
    'required' => 'Заповніть поле «:attribute».',
    'string' => 'Поле «:attribute» має бути текстом.',
    'unique' => 'Таке значення поля «:attribute» вже зайняте.',
    'url' => 'Поле «:attribute» має бути вебадресою.',

    'attributes' => [
        'author_name' => "ім'я", 'body' => 'текст', 'cover' => 'обкладинка', 'current_password' => 'поточний пароль', 'demo_url' => 'адреса демо',
        'description' => 'опис', 'email' => 'email', 'image' => 'фото', 'name' => 'назва', 'password' => 'пароль', 'position' => 'порядок',
        'published_at' => 'час публікації', 'repository_url' => 'адреса репозиторію', 'slug' => 'адреса', 'status' => 'статус',
    ],
];
