<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Fixed Demonstration Date
    |--------------------------------------------------------------------------
    | Used consistently across the demonstration so all timelines, schedules,
    | and overdue calculations remain deterministic.
    */
    'fixed_date' => '2026-12-22',

    /*
    |--------------------------------------------------------------------------
    | Optional Public Demo Gate Password
    |--------------------------------------------------------------------------
    | If set in .env (DEMO_ACCESS_PASSWORD), visitors must enter this password
    | before accessing the demonstration accounts.
    */
    'access_password' => env('DEMO_ACCESS_PASSWORD', ''),

    'organization_name' => 'Aman Welfare Organization',
    'demo_organization_name' => 'Demo Welfare',

    /*
    |--------------------------------------------------------------------------
    | Demonstration Accounts
    |--------------------------------------------------------------------------
    */
    'accounts' => [
        'programme_manager' => [
            'name' => 'Ahmed Raza',
            'email' => 'ahmed.raza@amanwelfare.org.pk',
            'password' => 'Demo@2026',
            'role' => 'programme_manager',
            'designation' => 'Programme Manager',
            'avatar_initials' => 'AR',
        ],
        'field_officer' => [
            'name' => 'Ayesha Khan',
            'email' => 'ayesha.khan@amanwelfare.org.pk',
            'password' => 'Demo@2026',
            'role' => 'field_officer',
            'designation' => 'Field Officer',
            'avatar_initials' => 'AK',
        ],
    ],
];

