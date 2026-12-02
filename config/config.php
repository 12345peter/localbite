<?php
declare(strict_types=1);

return [
    'app' => [
        'name' => 'LocalBite',
        'base_url' => '/LocalBite/public', // XAMPP: a projekt public mappájának URL-je
        'timezone' => 'Europe/Budapest',
        'reservation_duration_minutes' => 120,
        'opening_time' => '10:00',
        'closing_time' => '22:00',
    ],
    'database' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'localbite_v1',
        'user' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
];
