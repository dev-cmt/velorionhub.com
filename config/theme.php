<?php

return [

    'primary' => [
        'id' => 1,
        'slug' => 'primary',
        'name' => 'Primary (Default)',
        'version' => '1.0.0',
        'file_path' => 'themes.primary',
        'asset_path' => 'themes/primary',
        'controller' => App\Http\Controllers\Frontend\PrimaryController::class,
        'controller_file' => 'app/Http/Controllers/Frontend/PrimaryController.php',
        'service_file' => 'app/Services/Frontend/ThemeService.php',
        'view_dir' => 'resources/views/themes/primary',
        'public_dir' => 'public/themes/primary',
        'image' => 'backend/images/theme-defult.png',
    ],

    'theme1' => [
        'id' => 2,
        'slug' => 'theme1',
        'name' => 'VelorionHub',
        'version' => '1.0.0',
        'file_path' => 'themes.theme1',
        'asset_path' => 'themes/theme1',
        'controller' => App\Http\Controllers\Frontend\Theme1Controller::class,
        'controller_file' => 'app/Http/Controllers/Frontend/Theme1Controller.php',
        'service_file' => 'app/Services/Frontend/ThemeService.php',
        'view_dir' => 'resources/views/themes/theme1',
        'public_dir' => 'public/themes/theme1',
        'image' => 'backend/images/theme1.png',
    ],

    'theme2' => [
        'id' => 3,
        'slug' => 'theme2',
        'name' => 'Stitchman',
        'version' => '1.0.0',
        'file_path' => 'themes.theme2',
        'asset_path' => 'themes/theme2',
        'controller' => App\Http\Controllers\Frontend\Theme2Controller::class,
        'controller_file' => 'app/Http/Controllers/Frontend/Theme2Controller.php',
        'service_file' => 'app/Services/Frontend/ThemeService.php',
        'view_dir' => 'resources/views/themes/theme2',
        'public_dir' => 'public/themes/theme2',
        'image' => 'backend/images/theme2.png',
    ],

    'theme3' => [
        'id' => 4,
        'slug' => 'theme3',
        'name' => 'Nova',
        'version' => '1.0.0',
        'file_path' => 'themes.theme3',
        'asset_path' => 'themes/theme3',
        'controller' => App\Http\Controllers\Frontend\Theme3Controller::class,
        'controller_file' => 'app/Http/Controllers/Frontend/Theme3Controller.php',
        'service_file' => 'app/Services/Frontend/ThemeService.php',
        'view_dir' => 'resources/views/themes/theme3',
        'public_dir' => 'public/themes/theme3',
        'image' => 'backend/images/theme3.png',
    ],

    /**----------------------------------------------------------
     * Get Theme
     * ----------------------------------------------------------
     */
    'getTheme' => [
        'id' => 1,
        'slug' => 'primary',
        'name' => 'Primary (Default)',
        'version' => '1.0.0',
        'controller' => App\Http\Controllers\Frontend\PrimaryController::class,
        'controller_file' => 'app/Http/Controllers/Frontend/PrimaryController.php',
        'service_file' => 'app/Services/Frontend/ThemeService.php',
        'file_path' => 'themes.primary',
        'asset_path' => 'themes/primary',
        'view_dir' => 'resources/views/themes/primary',
        'public_dir' => 'public/themes/primary',
        'image' => 'backend/images/theme-defult.png',
    ],

    // Remote client configuration (set in remote store .env)
    'is_remote' => env('THEME_IS_REMOTE', false),
    'master_url' => env('THEME_MASTER_URL', env('APP_URL')),
    'store_id' => env('THEME_STORE_ID', 1),
    'sync_token' => env('THEME_SYNC_TOKEN'),
];
