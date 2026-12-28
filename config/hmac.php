<?php

return [
    'outbound' => [
        'lucas' => [
            'client_id' => env('HMAC_CLIENT_ID', 'mobile-cms-api'),
            'keys' => env('LUCAS_KEYS'),
            'url' => env('LUCAS_BASE_URL'),
        ],
    ],

    'inbound' => [
        'lucas' => [
            'client_id' => env('LUCAS_CLIENT_ID', 'mobile-cms-api'),
            'keys' => env('LUCAS_KEYS')
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Request Time Tolerance
    |--------------------------------------------------------------------------
    |
    | The seconds an X-Request-Time header may differ from the server time, in
    | either direction. A nonce is remembered for twice this tolerance plus one
    | minute, so a request cannot be replayed after its nonce is forgotten.
    |
    */
    'request_time_tolerance' => (int) env('HMAC_REQUEST_TIME_TOLERANCE', 300),

    'query' => [
        'max_length' => (int) env('HMAC_QUERY_MAX_LENGTH', 1024),
        'max_parameters' => (int) env('HMAC_QUERY_MAX_PARAMETERS', 25),
        'max_nesting' => (int) env('HMAC_QUERY_MAX_NESTING', 2),
    ],

];
