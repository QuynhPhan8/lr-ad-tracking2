<?php

/**
 * Author: Pinebranch
 */

use App\Modules\Menu\Types\MenuTypeCustom;

return [
    /*
    |--------------------------------------------------------------------------
    | Date format
    |--------------------------------------------------------------------------
    */
    'date_format' => 'd/m/Y',
    'datetime_format' => 'd/m/Y H:i',

    /*
    |--------------------------------------------------------------------------
    | Available locales
    |--------------------------------------------------------------------------
    |
    | List all locales that your application works with
    |
    */
    'available_locales' => [
        'vi' => [
            'name' => 'vi',
            'label' => 'Tiếng Việt',
            'date_format' => 'd-m-Y',
            'datetime_format' => 'd-m-Y H:i',
        ],
        // 'en' => [
        //     'name' => 'en',
        //     'label' => 'English',
        //     'date_format' => 'm-d-Y',
        //     'datetime_format' => 'd-m-Y H:i',
        // ],
    ],

    'default_locale' => 'vi',

    /*
    |--------------------------------------------------------------------------
    | Master Admin Id & Admin Role Id
    |--------------------------------------------------------------------------
    |
    | ID of user who is master admin (has all permissions, can not be deleted)
    */

    'master_admin_ids' => [16],
    'master_admin_role_id' => 1,
    'system_role_ids' => [1, 2, 3], // roles can not be deleted
    'default_role' => 'guest',

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    |
    */

    'activity_log_excluded' => ['updated_at', 'updated_by', 'created_at', 'created_by', 'deleted_at', 'deleted_by'],

    /*
    |--------------------------------------------------------------------------
    | Routes
    |--------------------------------------------------------------------------
    |
    */

    'backend_prefix' => env('APP_BACKEND_PREFIX', 'cms'),

    /*
    |--------------------------------------------------------------------------
    | Menu
    |--------------------------------------------------------------------------
    |
    */

    /* Menu Positions */
    'menu_positions' => [
        'primary' => 'Primary Menu',
    ],

    /* Menu Types */
    'menu_types' => [
        // 'custom' => MenuTypeCustom::class,
        // 'tuan' => MenuTypeTuan::class,
        // 'hoc_phan' => MenuTypeHocPhan::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Backend layout
    |--------------------------------------------------------------------------
    |
    */

    'backend_menu_position' => 'left',

    /*
    |--------------------------------------------------------------------------
    | Other
    |--------------------------------------------------------------------------
    |
    */

    'logo' => '/uploads/logo-ad.png',
    'logo_mobile' => '/uploads/logo-ad.png',
    'favicon' => '/uploads/fav-ad-icon.png',

    /* ---------- config theo từng site ---------- */

];
