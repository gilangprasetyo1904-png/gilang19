<?php

declare(strict_types=1);

return [
    'name' => 'TOKO GILANG — Toko Komputer & Aksesoris',
    'env' => 'local',
    'debug' => true,
    'url' => 'http://localhost/toko-komputer-gilang/public',
    'timezone' => 'Asia/Jakarta',
    'locale' => 'id_ID',
    'currency' => 'Rp',
    'upload' => [
        'max_size' => 2 * 1024 * 1024, // 2MB
        'allowed_mimes' => [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ],
        'base_path' => dirname(__DIR__) . '/public/uploads',
        'base_url' => 'http://localhost/toko-komputer-gilang/public/uploads',
    ],
    'security' => [
        'login_max_attempts' => 5,
        'login_lockout_seconds' => 900, // 15 menit
        'session_lifetime' => 7200, // 2 jam
    ],
];