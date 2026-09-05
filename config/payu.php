<?php

return [
    /*
    |--------------------------------------------------------------------------
    | PayU Payment Gateway Credentials & Config
    |--------------------------------------------------------------------------
    */

    'merchant_key' => env('PAYU_MERCHANT_KEY', 'OjO3Fy'),
    'salt' => env('PAYU_SALT', '3LciQ6nTcVgG4p1RKxhBERuFaMoiGwDG'),
    'client_id' => 'abaf40e4c786ca2ad1469b45da69a3bc365ca08ad90ccc304db5ac937cea05ad',
    'client_secret' => 'e3e9f40febace41d50bcd91ecf4132d1fbf074d2fb7a0a54d6e465bcc1710eb5',
    'env' => env('PAYU_ENV', 'production'), // 'test' or 'production'
    'action_url' => env('PAYU_ENV', 'test') === 'production' 
        ? 'https://secure.payu.in/_payment'
        : 'https://test.payu.in/_payment',
];
