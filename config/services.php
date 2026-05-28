<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // SMM Panel API Configuration
    'followersmore' => [
        'api_key' => env('FOLLOWERSMORE_API_KEY', ''),
        'api_url' => env('FOLLOWERSMORE_API_URL', 'https://followersmore.com/api/v2'),
    ],
    'smmwiz' => [
        'api_key' => env('SMMWIZ_API_KEY', '5b9b4d50c2156bf5bff68d3e482852b8'),
        'api_url' => env('SMMWIZ_API_URL', 'https://smmwiz.com/api/v2'),
    ],
    'likes' => [
        'provider' => env('LIKES_PROVIDER', 'demo'),
        'api_key' => env('LIKES_API_KEY', ''),
        'api_url' => env('LIKES_API_URL', ''),
    ],
    'followers' => [
        'provider' => env('FOLLOWERS_PROVIDER', 'demo'),
        'api_key' => env('FOLLOWERS_API_KEY', ''),
        'api_url' => env('FOLLOWERS_API_URL', ''),
    ],
    'comments' => [
        'provider' => env('COMMENTS_PROVIDER', 'demo'),
        'api_key' => env('COMMENTS_API_KEY', ''),
        'api_url' => env('COMMENTS_API_URL', ''),
    ],
    'bluetick' => [
        'provider' => env('BLUETICK_PROVIDER', 'demo'),
        'api_key' => env('BLUETICK_API_KEY', ''),
        'api_url' => env('BLUETICK_API_URL', ''),
    ],
    'email' => [
        'provider' => env('EMAIL_PROVIDER', 'demo'),
        'api_key' => env('EMAIL_API_KEY', ''),
        'api_url' => env('EMAIL_API_URL', ''),
    ],
    'whatsapp' => [
        'provider' => env('WHATSAPP_PROVIDER', 'demo'),
        'api_key' => env('WHATSAPP_API_KEY', ''),
        'api_url' => env('WHATSAPP_API_URL', ''),
    ],
];