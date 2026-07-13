<?php

return [

    /*
    |--------------------------------------------------------------------------
    | RMG State Restrictions
    |--------------------------------------------------------------------------
    |
    | Indian states where real-money gaming content must be suppressed.
    | Clients may report state via X-Geo-State; server-side IP lookup can be
    | layered in later without changing the API contract.
    |
    */

    'blocked_states' => [
        'TS' => 'Telangana',
        'OR' => 'Odisha',
        'AP' => 'Andhra Pradesh',
    ],

    /*
    | Pages that show RMG listings and must swap to the restricted layout
    | when the user is in a blocked state.
    */

    'geo_gated_route_keys' => [
        'dashboard',
        'bonuses',
    ],

    /*
    | Pages always available regardless of geo state (legal / informational).
    */

    'geo_exempt_route_keys' => [
        'about_us',
        'disclaimer',
        'privacy_policy',
        'terms_conditions',
        'official_channel',
    ],

    'supported_locales' => [
        'en-IN',
        'hi-IN',
    ],

    'default_locale' => 'en-IN',

];
