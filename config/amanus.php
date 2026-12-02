<?php

/*
 * Configuration: amanus.
 *
 * @author abdullah
 */
return [
    // Used only while seeding an empty database.
    'admin_email' => env('ADMIN_EMAIL', 'admin@example.com'),
    'admin_password' => env('ADMIN_PASSWORD', ''),
    'seed_demo' => (bool) env('SEED_DEMO', false),
];
