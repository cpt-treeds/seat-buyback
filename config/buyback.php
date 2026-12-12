<?php

return [
    'janice' => [
        'base_url' => env('JANICE_BASE_URL', 'https://janice.e-351.com/api/rest/v1'),
        'api_key' => env('JANICE_API_KEY'),
        'timeout' => (int) env('JANICE_TIMEOUT', 20),
    ],
    'percentage' => (float) env('BUYBACK_PERCENTAGE', 90),
    'default_location' => env('BUYBACK_DEFAULT_LOCATION', 'Jita 4-4'),
    'minimum_payout' => (float) env('BUYBACK_MINIMUM_PAYOUT', 100000),
    'admin_user_ids' => array_values(array_filter(array_map(
        'intval',
        explode(',', (string) env('BUYBACK_ADMIN_USER_IDS', ''))
    ))),
    'locations' => [
        'Jita 4-4' => ['label' => 'Jita 4-4', 'enabled' => true],
    ],
    // Confirm these paths against your live Janice response before production.
    'mapping' => [
        'item_name' => 'itemType.name',
        'type_id' => 'itemType.eid',
        'market_name' => 'market.name',
        'unit_price' => 'price',
        'quantity' => 'quantity',
        'total_price' => 'total',
    ],
];
