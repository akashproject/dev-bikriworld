<?php

return [
    /*
    |--------------------------------------------------------------------------
    | PayU Payment Gateway Credentials & Config
    |--------------------------------------------------------------------------
    */

    'merchant_key' => env('PAYU_MERCHANT_KEY', 'nQFVLU'),
    'salt' => env('PAYU_SALT', '7SAHgQflu1TMasjQJxWqI8SBQtphXuqo'),
    'client_id' => '7ec43e52f500562f4975a8928f7e764b7a9b018bd394474475b7ec984110d697',
    'client_secret' => 'ecfb01b59443049d06b0423f0c346133848d00428b7b4a7b5537fd3bdffd73c3',
    'env' => env('PAYU_ENV', 'test'), // 'test' or 'production'
    'action_url' => env('PAYU_ENV', 'test') === 'production' 
        ? 'https://secure.payu.in/_payment' 
        : 'https://test.payu.in/_payment',
];
