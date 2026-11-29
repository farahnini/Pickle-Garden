<?php

/*
 * Court rates in RM per hour, copied from the venue's Courtsite page
 * (Opening hours & Pricing) on 29 November 2026. Courtsite has the final price.
 * These are starting values only: once saved in Admin > Court rates, the saved ones are used.
 */
return [
    'promo_until' => '2026-12-31',

    'promo' => [
        'Monday to Friday' => [
            '8am – 6pm' => 'RM 60',
            '6pm – 8pm' => 'RM 90, or RM 150 for 2 hours',
            '8pm – 10pm' => 'RM 90',
            '10pm – 1am' => 'RM 75',
        ],
        'Saturday and Sunday' => ['8am – 1am' => 'RM 70'],
        'Public holidays' => ['8am – 1am' => 'RM 60'],
    ],

    'normal' => [
        'Monday to Friday' => [
            '8am – 6pm' => 'RM 60',
            '6pm – 10pm' => 'RM 90',
            '10pm – 1am' => 'RM 75',
        ],
        'Saturday and Sunday' => ['8am – 1am' => 'RM 85'],
        'Public holidays' => ['8am – 1am' => 'RM 60'],
    ],
];
