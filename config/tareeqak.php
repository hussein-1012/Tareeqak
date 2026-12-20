<?php

declare(strict_types=1);

return [
    'pagination' => [
        'catalog' => 12,
        'table' => 15,
    ],
    'uploads' => [
        'avatar_max_kb' => 2048,
        'thumbnail_max_kb' => 2048,
        'lesson_file_max_kb' => 10240,
    ],
    'cache_ttl_seconds' => 300,
    'chart_months' => 6,
    'admin' => [
        'name' => env('ADMIN_NAME', 'Tareeqak Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@tareeqak.test'),
        'password' => env('ADMIN_PASSWORD', 'password'),
    ],
];
