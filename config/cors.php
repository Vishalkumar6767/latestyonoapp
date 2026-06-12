<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Controls which origins may call the API from a browser. In local dev the
    | React app uses Vite's proxy (same-origin), so CORS is not exercised; this
    | config matters once the SPA is deployed to its own domain.
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    // Add your deployed frontend origin(s) here, or use FRONTEND_URL in .env.
    'allowed_origins' => array_filter([
        env('FRONTEND_URL'),                 // e.g. https://latestyonoapp.com
        'http://localhost:5173',
        'http://127.0.0.1:5173',
    ]),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // The public API is stateless/token-based; cookies are not required.
    'supports_credentials' => false,

];
