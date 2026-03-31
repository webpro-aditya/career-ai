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

    'gemini' => [
        'key'        => env('GEMINI_API_KEY'),
        'model'      => env('GEMINI_MODEL', 'gemini-2.5-flash-preview-04-17'),
        'mock_mode'  => env('GEMINI_MOCK_MODE', false),
    ],

    'razorpay' => [
        'mode' => env('RAZORPAY_MODE', 'test'), // 'test' or 'live'
        'currency' => env('RAZORPAY_CURRENCY', 'INR'),
        'test' => [
            'key_id'     => env('RAZORPAY_TEST_KEY_ID'),
            'key_secret' => env('RAZORPAY_TEST_KEY_SECRET'),
            'plan_id1'    => env('RAZORPAY_TEST_PLAN_ID1'),
            'plan_id2'    => env('RAZORPAY_TEST_PLAN_ID2'),
        ],
        'live' => [
            'key_id'     => env('RAZORPAY_LIVE_KEY_ID'),
            'key_secret' => env('RAZORPAY_LIVE_KEY_SECRET'),
            'plan_id1'    => env('RAZORPAY_LIVE_PLAN_ID1'),
            'plan_id2'    => env('RAZORPAY_LIVE_PLAN_ID2'),
        ]   
    ],



];
