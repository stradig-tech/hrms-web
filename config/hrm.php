<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Weekly Holiday / Weekend Days (Carbon ISO day numbers: 1=Mon ... 7=Sun)
    |--------------------------------------------------------------------------
    | Bangladesh standard corporate weekend is Friday (5) & Saturday (6).
    | Override via HRM_WEEKEND_DAYS=6,7 in .env for Saturday–Sunday regions.
    */
    'weekend_days' => array_map(
        'intval',
        array_filter(explode(',', (string) env('HRM_WEEKEND_DAYS', '5,6')))
    ),

    /*
    |--------------------------------------------------------------------------
    | Allow public /admin/signup registration
    |--------------------------------------------------------------------------
    | Kept disabled by default once at least one Super Admin exists so
    | anonymous visitors cannot self-assign Super Admin privileges.
    */
    'allow_public_signup' => (bool) env('HRM_ALLOW_PUBLIC_SIGNUP', false),

    /*
    |--------------------------------------------------------------------------
    | Disk for private leave attachments
    |--------------------------------------------------------------------------
    */
    'private_attachments_disk' => env('HRM_ATTACHMENTS_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Show Quick Demo Login buttons on /admin/login
    |--------------------------------------------------------------------------
    | Enabled automatically in local environment, or explicitly via
    | HRM_SHOW_DEMO_LOGINS=true on public client showcase demos.
    */
    'show_demo_logins' => (bool) env('HRM_SHOW_DEMO_LOGINS', env('APP_ENV', 'production') === 'local'),
];
