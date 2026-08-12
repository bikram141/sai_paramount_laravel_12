<?php

return [
    'notification_email' => env('PRODUCT_NOTIFICATION_EMAIL', 'bikramlenka98@gmail.com'),
    'cache_ttl' => (int) env('PRODUCT_CACHE_TTL', 300),
    'default_per_page' => (int) env('PRODUCTS_PER_PAGE', 15),
    'max_per_page' => (int) env('PRODUCTS_MAX_PER_PAGE', 100),
];
