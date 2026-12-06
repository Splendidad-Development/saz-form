<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Export Password
    |--------------------------------------------------------------------------
    |
    | The password required to open the registrations export page. When it
    | is not set, the export page stays locked for everyone.
    |
    */

    'export_password' => env('REGISTRATION_EXPORT_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Export Unlock Lifetime
    |--------------------------------------------------------------------------
    |
    | How many minutes the export page stays unlocked after the correct
    | password has been entered.
    |
    */

    'export_unlock_minutes' => (int) env('REGISTRATION_EXPORT_UNLOCK_MINUTES', 30),

];
