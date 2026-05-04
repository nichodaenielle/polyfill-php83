<?php

return [
    'app_name'    => env('BRAND_APP_NAME', 'RECAP'),
    'tagline'     => env('BRAND_TAGLINE', 'Attendance & Records System'),
    'logo_url'      => env('BRAND_LOGO_URL', null),        // Full lockup — login/register pages
    'logo_white_url' => env('BRAND_LOGO_WHITE_URL', null),  // White version — sidebar on dark bg
    'logo_dark_url'  => env('BRAND_LOGO_DARK_URL', null),   // Dark version — reports/print
    'logo_icon_url'  => env('BRAND_LOGO_ICON_URL', null),   // Icon only — sidebar icon slot
    'accent'      => env('BRAND_ACCENT', '#3b82f6'), // Platform-level accent (login/register pages)
    'support_url' => env('BRAND_SUPPORT_URL', null),
    'website_url' => env('BRAND_WEBSITE_URL', null),

    // Registration flow: 'auto' (email verify only) or 'approval' (superadmin must approve)
    'registration_mode' => env('REGISTRATION_MODE', 'approval'),
];
