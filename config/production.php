<?php

return [
    'modes' => [
        'exit', 'testMode', 'backend', 'frontend', 'full'
    ],
    'destination' => [
        'ip' => '81.12.53.124',
        'user' => 'admin',
        'name' => 'main.itbazar.com',
        'path' => '/home/admin/domains/itbazar.com',
        'php' => [
            'version' => '8.1',
            'alias' => '81',
            'path' => '/usr/local/php81/bin/php',
        ],
    ],
    'encoder' => [
        'driver' => 'sourceguardian',           //'ioncube',
        'name' => 'main.itbazar.com',
        'path' => '/opt/sourceguardian-14',     //'/opt/ioncube-encoder5-basic-11.0',
        'user' => 'root',
        'exclude' => []
    ],
    'intermediate' => [
        'user' => 'admin',
        'name' => 'main.itbazar.com',
        'path' => '/home/admin/laravel-production-temp/itb-project-laravel-10',
        'php' => [
            'version' => '8.1',
            'alias' => '81',
            'path' => '/usr/local/php81/bin/php',
        ],
    ],
    'local' => [
        'user' => 'hadi',
        'name' => 'localhost',
        'path' => '/home/hadi/my-git/ITB/itbazar.com',
        'php' => [
            'version' => '8.1',
            'alias' => '81',
            'path' => '/usr/local/bin/php81',
        ],
    ],
    'backup' => [
        'user' => 'root',
        'name' => 'pvds.pourabbas.net',
        'path' => '/root/BACKUPS/versions/itbazar.com.versions',
    ],
    'timeout' => 600,
    'front' => [
        'driver' => 'vite',
        'directory' => '.',
    ],
    'exclude' => ['db', 'storage', 'temp'],
];
