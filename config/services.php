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

    // ربط Meta (فيسبوك + انستجرام) — تقارير الإعلانات و Leads الفورمات
    'meta' => [
        'access_token'      => env('META_ACCESS_TOKEN'),
        'ad_account_id'     => env('META_AD_ACCOUNT_ID'),
        'page_id'           => env('META_PAGE_ID'),
        'page_token'        => env('META_PAGE_TOKEN'),
        'graph_version'     => env('META_GRAPH_VERSION', 'v21.0'),
        // من يُسجَّل منشئاً للحملات المسحوبة تلقائياً (افتراضياً أول أدمن)
        'campaign_owner_id' => env('META_CAMPAIGN_OWNER_ID'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
