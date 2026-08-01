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
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    /*
    |--------------------------------------------------------------------------
    | ORANGE MONEY CONFIGURATION
    |--------------------------------------------------------------------------
    |
    | Configuration pour l'intégration du paiement mobile Orange Money
    |
    */
    'orange_money' => [
        'api_key' => env('ORANGE_MONEY_API_KEY'),
        'api_secret' => env('ORANGE_MONEY_API_SECRET'),
        'base_url' => env('ORANGE_MONEY_BASE_URL', 'https://api.orange.com'),
        'token_url' => env('ORANGE_MONEY_TOKEN_URL', 'https://api.orange.com/token'),
        'merchant_id' => env('ORANGE_MONEY_MERCHANT_ID'),
        'webhook_secret' => env('ORANGE_MONEY_WEBHOOK_SECRET'),
        'sandbox' => env('ORANGE_MONEY_SANDBOX', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | WAVE CONFIGURATION
    |--------------------------------------------------------------------------
    |
    | Configuration pour l'intégration du paiement mobile Wave
    |
    */
    'wave' => [
        'api_key' => env('WAVE_API_KEY'),
        'api_secret' => env('WAVE_API_SECRET'),
        'base_url' => env('WAVE_BASE_URL', 'https://api.wave.com'),
        'webhook_secret' => env('WAVE_WEBHOOK_SECRET'),
        'sandbox' => env('WAVE_SANDBOX', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | WEBHOOK SECURITY CONFIGURATION
    |--------------------------------------------------------------------------
    |
    | Configuration pour la sécurité des webhooks
    |
    */
    'webhook' => [
        'secret' => env('WEBHOOK_SECRET'),
    ],

];
