<?php

use Illuminate\Support\Facades\Schedule;

// -------------------------------------------------------
// Laravel 11 Scheduler — routes/console.php
// Run via: php artisan schedule:run (setiap menit via cron)
// -------------------------------------------------------
Schedule::command('certifications:check')
    ->dailyAt('07:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping()
    ->runInBackground();
