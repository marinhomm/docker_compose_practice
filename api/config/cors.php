<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin requests your application
    | may execute. Examples of cross-origin requests include sending an Ajax
    | request from a different domain than your application.
    |
    | For more information on CORS, typically you would consider the following:
    | - https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    | - https://portswigger.net/web-security/cors
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'logout', 'info-by-laravel'],

    'allowed_methods' => ['*',],

    'allowed_origins' => ['*',],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*',],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
