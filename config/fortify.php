<?php

use Laravel\Fortify\Features;

return [
    'guard' => 'web',

    'passwords' => 'users',

    'username' => 'username',

    'email' => 'email',

    // Pertahankan huruf besar/kecil tampilan username (misal Nadia048); pencarian login tetap case-insensitive.
    'lowercase_usernames' => false,

    'home' => '/beranda',

    'prefix' => '',

    'domain' => null,

    'paths' => [
        'login' => '/masuk',
        'register' => '/daftar',
        'logout' => '/keluar',
    ],

    'middleware' => ['web'],

    'limiters' => [
        'login' => 'login',
    ],

    'views' => false,

    'features' => [
        Features::registration(),
    ],
];
