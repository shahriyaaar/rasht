<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Health Page Token
    |--------------------------------------------------------------------------
    |
    | The token required to view the health page at "/health". The page is
    | hidden behind a 404 whenever this value is empty, so forgetting to set
    | it never exposes the page publicly.
    |
    */

    'token' => env('HEALTH_TOKEN'),

];
