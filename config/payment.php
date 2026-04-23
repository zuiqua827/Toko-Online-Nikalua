<?php

return [
    'default_driver' => env('PAYMENT_DRIVER', 'manual'),

    'drivers' => [
        'manual' => [
            'label' => 'Manual Transfer',
            'enabled' => true,
        ],
        'midtrans' => [
            'server_key' => env('MIDTRANS_SERVER_KEY'),
            'client_key' => env('MIDTRANS_CLIENT_KEY'),
            'merchant_id' => env('MIDTRANS_MERCHANT_ID'),
            'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
        ],
    ],
];
