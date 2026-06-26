<?php
return [
    // pretty names (used for plan_label fallback)
    'names' => [
        'starter'    => 'Starter',
        'basic'      => 'Basic',
        'premium'    => 'Premium',
        'enterprise' => 'Enterprise',
        'trial'      => 'Trial',
        'free'       => 'Free',
    ],

    // prices you already show in UI (used for MRR)
    'prices' => [
        'starter'    => ['month' => 49,  'year' => 490],
        'basic'      => ['month' => 159, 'year' => 1590],
        'premium'    => ['month' => 299, 'year' => 2990],
        'enterprise' => ['month' => 799, 'year' => 7990],
    ],
];
