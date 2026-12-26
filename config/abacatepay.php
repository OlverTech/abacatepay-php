<?php

declare(strict_types=1);

return [
    'api_key' => (string) env('ABACATEPAY_API_KEY', ''),

    'webhook_secret' => (string) env('ABACATEPAY_WEBHOOK_SECRET', ''),

    'base_url' => (string) env('ABACATEPAY_BASE_URL', 'https://api.abacatepay.com/v2'),

    // Em segundos.
    'timeout' => (string) env('ABACATEPAY_TIMEOUT', '30'),

    'connect_timeout' => (string) env('ABACATEPAY_CONNECT_TIMEOUT', '10'),

    // Repetições automáticas, só em chamadas sem risco de repetir a operação.
    'max_retries' => (string) env('ABACATEPAY_MAX_RETRIES', '2'),
];
