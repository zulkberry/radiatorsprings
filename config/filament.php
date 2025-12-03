<?php

use Filament\Pages\Auth\Login;
use App\Models\Admin;

return [

    /*
    |--------------------------------------------------------------------------
    | Filament Broadcasting
    |--------------------------------------------------------------------------
    */
    'broadcasting' => [
        // 'echo' => [
        //     'broadcaster' => 'pusher',
        //     'key' => env('VITE_PUSHER_APP_KEY'),
        //     'cluster' => env('VITE_PUSHER_APP_CLUSTER'),
        //     'wsHost' => env('VITE_PUSHER_HOST'),
        //     'wsPort' => env('VITE_PUSHER_PORT'),
        //     'wssPort' => env('VITE_PUSHER_PORT'),
        //     'authEndpoint' => '/broadcasting/auth',
        //     'disableStats' => true,
        //     'encrypted' => true,
        //     'forceTLS' => true,
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    */
    'default_filesystem_disk' => env('FILAMENT_FILESYSTEM_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Assets & Cache
    |--------------------------------------------------------------------------
    */
    'assets_path' => null,
    'cache_path' => base_path('bootstrap/cache/filament'),

    /*
    |--------------------------------------------------------------------------
    | Route Prefix
    |--------------------------------------------------------------------------
    */
    'system_route_prefix' => 'admin',

    /*
    |--------------------------------------------------------------------------
    | Panels
    |--------------------------------------------------------------------------
    */
    'panels' => [
        App\Providers\Filament\AdminPanelProvider::class,
    ],


    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    */
    'auth' => [
        'pages' => [
            'login' => \Filament\Pages\Auth\Login::class,
            'profile' => \Filament\Pages\Auth\EditProfile::class,
        ],
        'password_reset' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | User Model
    |--------------------------------------------------------------------------
    */
    'user' => [
        // 🔹 Model admin yang digunakan untuk login ke Filament
        'model' => Admin::class,
    ],

];
