<?php

return [
    'default_provider' => env('SHIPMENT_PROVIDER', 'internal'),

    'providers' => [
        'internal' => [
            'label' => 'Internal Delivery',
            'enabled' => true,
        ],
        'jne' => [
            'api_key' => env('JNE_API_KEY'),
        ],
        'gosend' => [
            'api_key' => env('GOSEND_API_KEY'),
        ],
    ],
];
