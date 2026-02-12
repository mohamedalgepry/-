<?php

declare(strict_types=1);

return [
    'name' => 'Algebrystore',
    'app_url' => env('APP_URL', 'http://localhost/algebrystore/public'),
    'timezone' => 'Asia/Riyadh',
    'locale' => 'ar',
    'rtl' => true,
    'paths' => [
        'cache' => __DIR__ . '/../storage/cache',
        'logs' => __DIR__ . '/../storage/logs/app.log',
        'queue' => __DIR__ . '/../storage/queue',
        'plugins' => __DIR__ . '/../app/plugins',
        'backups' => __DIR__ . '/../storage/backups',
    ],
    'session' => [
        'name' => 'ALGEBRASTORE_SESSION',
    ],
    'security' => [
        'jwt_secret' => env('JWT_SECRET', 'replace-with-secure-key'),
        'rate_limit' => ['window' => 60, 'max_attempts' => 150],
    ],
    'cdn' => [
        'enabled' => false,
        'base_url' => env('CDN_URL', ''),
        'asset_version' => '1.0.0',
    ],
];
