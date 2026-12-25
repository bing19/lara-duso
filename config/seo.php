<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Preferred public URL
    |--------------------------------------------------------------------------
    |
    | Canonical URLs must not depend on the host from which a request arrived.
    | This also keeps old catalog.duso.ua URLs from becoming canonicals.
    |
    */
    'canonical_url' => env('SEO_CANONICAL_URL', 'https://duso.ua'),
];
