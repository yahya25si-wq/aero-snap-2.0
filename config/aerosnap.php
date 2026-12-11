<?php

/*
|--------------------------------------------------------------------------
| Aero.Snap product configuration
|--------------------------------------------------------------------------
| Tier ranks: free = 0, pro = 1, premium = 2. A catalog item (frame, sticker,
| filter, layout) is available when the user's rank >= the item's rank.
*/
return [
    'tiers' => ['free' => 0, 'pro' => 1, 'premium' => 2],

    // Minimum tier needed for each editor capability (enforced in StudioController::export).
    'features' => [
        'brightness' => 'free', 'contrast' => 'free', 'zoom' => 'free', 'rotate' => 'free', 'flip' => 'free',
        'caption' => 'free', 'date' => 'free', 'frame_color' => 'free',
        'saturation' => 'pro', 'exposure' => 'pro', 'spacing' => 'pro', 'radius' => 'pro', 'frame_thickness' => 'pro',
        'temperature' => 'premium', 'pan' => 'premium',
    ],

    // Export quality presets (render scale is applied client-side; tier is enforced server-side).
    'qualities' => ['standard' => 'free', 'high' => 'pro', 'ultra' => 'premium'],

    'photos' => [
        'disk' => 'local',                 // private disk: storage/app/private
        'max_kb' => 8192,
        'per_user_limit' => (int) env('AEROSNAP_PHOTOS_PER_USER', 60),
    ],

    'locale' => env('AEROSNAP_LOCALE', 'id'),

    'contact_email' => env('CONTACT_EMAIL'),
];
