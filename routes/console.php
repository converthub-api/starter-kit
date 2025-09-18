<?php

use Illuminate\Support\Facades\Schedule;

// Schedule the fetch formats command to run every 30 minutes
Schedule::command('converthub:fetch-formats')->everyThirtyMinutes()
    ->withoutOverlapping()
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/converthub-formats.log'));

// Schedule the cleanup command to run daily at 2 AM
// Deletes conversions older than 24 hours for privacy compliance
Schedule::command('conversions:cleanup')->dailyAt('02:00')
    ->withoutOverlapping()
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/conversions-cleanup.log'));

// Alternative: Run cleanup every 6 hours for more frequent privacy compliance
// Schedule::command('conversions:cleanup')->everySixHours()
//     ->withoutOverlapping()
//     ->runInBackground()
//     ->appendOutputTo(storage_path('logs/conversions-cleanup.log'));
