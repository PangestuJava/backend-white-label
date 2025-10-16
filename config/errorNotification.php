<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Error Notification Settings
    |--------------------------------------------------------------------------
    |
    | Configure server error notification system that sends emails to IT team
    | when HTTP 500+ errors occur.
    |
    */

    // Enable or disable error notifications
    'error_notification_enabled' => env('IT_ERROR_NOTIFICATION_ENABLED', true),

    // IT team email addresses (will be used if telescope.admin_emails is not set)
    'it_team_emails' => env('IT_TEAM_EMAILS', env('TELESCOPE_ADMIN_EMAILS', '')),

];
