<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Display time zone
    |--------------------------------------------------------------------------
    |
    | Dates are stored in UTC (see config/app.php). The admin forms show and
    | accept dates in this time zone and convert them to UTC on save.
    |
    */

    'display_timezone' => env('JOURNAL_DISPLAY_TIMEZONE', 'Europe/Kyiv'),

    /*
    |--------------------------------------------------------------------------
    | Administrator account
    |--------------------------------------------------------------------------
    |
    | Used only by AdminSeeder. The password has no default on purpose.
    |
    */

    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Author
    |--------------------------------------------------------------------------
    |
    | Shown on the home page, the About page and in the footer. Empty values
    | are left out of the pages.
    |
    */

    'author' => [
        'name' => env('JOURNAL_AUTHOR_NAME'),
        'email' => env('JOURNAL_CONTACT_EMAIL'),
        'github_url' => env('JOURNAL_GITHUB_URL'),
    ],

    // The "What I'm learning now" block on the home page. Empty hides it.
    'learning_now' => 'Git flow, GitHub Actions, Docker and deploying to AWS.',

    'posts_per_page' => 10,

    'admin_posts_per_page' => 20,

];
