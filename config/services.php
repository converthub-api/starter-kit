<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'converthub' => [
        'api_key' => env('CONVERTHUB_API_KEY'),
        'api_url' => env('CONVERTHUB_API_URL', 'https://api.converthub.com/v2'),
        'webhook_url' => env('CONVERTHUB_WEBHOOK_URL'),
        'chunk_size' => env('CONVERTHUB_CHUNK_SIZE', 5242880), // 5MB default
        'max_file_size' => env('CONVERTHUB_MAX_FILE_SIZE', 52428800), // 50MB for direct upload
        'polling_interval' => env('CONVERTHUB_POLLING_INTERVAL', 2), // seconds
        'max_polling_attempts' => env('CONVERTHUB_MAX_POLLING_ATTEMPTS', 30),
    ],

];
