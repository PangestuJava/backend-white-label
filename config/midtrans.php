<?php


return [
    'endpoint' => env('MIDTRANS_ENDPOINT', 'https://api.sandbox.midtrans.com/v2/charge'),
    'endpoint_tour' => env('MIDTRANS_ENDPOINT_TOUR', 'https://api.sandbox.midtrans.com/v1/payment-links'),
    // Do NOT provide default secret values here. Configure via environment variables only.
    'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
    'server_key' => env('MIDTRANS_SERVER_KEY', ''),
    // Default to false to avoid accidental production mode
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),
];
