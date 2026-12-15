<?php

return [
    'api_key' => env('FINTAR_API_KEY', ''),
    'base_url' => rtrim((string) env('FINTAR_BASE_URL', 'https://sandbox.fintar.id/api/v1'), '/'),
    'webhook_secret' => env('FINTAR_WEBHOOK_SECRET', ''),
];
