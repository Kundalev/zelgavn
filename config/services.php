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

//    'postmark' => [
//        'token' => env('POSTMARK_TOKEN'),
//    ],
//
//    'ses' => [
//        'key' => env('AWS_ACCESS_KEY_ID'),
//        'secret' => env('AWS_SECRET_ACCESS_KEY'),
//        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
//    ],
//
//    'resend' => [
//        'key' => env('RESEND_KEY'),
//    ],
//
//    'slack' => [
//        'notifications' => [
//            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
//            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
//        ],
//    ],

	'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
    ],

    'ses' => [
        'key' => env('SES_KEY'),
        'secret' => env('SES_SECRET'),
        'region' => env('SES_REGION', 'us-east-1'),
    ],

    'sparkpost' => [
        'secret' => env('SPARKPOST_SECRET'),
    ],

    'stripe' => [
        'model' => App\User::class,
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
    ],

    'crm' => [
        'url' => 'https://crm.a-100.by',
        'username' => 'a100\zg-mail-lead',
        'password' => '3zwfCOvp9BFxu8',
    ],
    'crmPost' => [
        'url' => 'https://prod-160.westeurope.logic.azure.com:443/workflows/63d9994d43a740678e1e6da276131339/triggers/manual/paths/invoke?api-version=2016-06-01&sp=%2Ftriggers%2Fmanual%2Frun&sv=1.0&sig=KZkjOvGUqK6UYryT1slDWpMXrsnfBC_19jbuzYYEg_I',
        'urlTest' => 'https://prod-111.westeurope.logic.azure.com:443/workflows/3c8940207a414a39a6f0071477009273/triggers/manual/paths/invoke?api-version=2016-06-01&sp=%2Ftriggers%2Fmanual%2Frun&sv=1.0&sig=gqgvQYq67L1WyOArn-cJu52DquwmDxkPwkIObJo5H5k',
    ],
    'sms' => [
        'url' => 'https://smsline-api.bam-boo.eu',
        'username' => 'astodevelopment_sajt',
        'password' => '9PXvlAImT3uK',
        'alphaname' => 'A100Dev',
    ],
];