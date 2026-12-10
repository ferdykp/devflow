<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

Schedule::command('devflow:github-reconcile --stale=30')->everyTenMinutes()->withoutOverlapping();
Schedule::command('devflow:send-daily-commit-reminders')->everyMinute()->withoutOverlapping();
Schedule::command('devflow:send-planning-reminders')->everyMinute()->withoutOverlapping();
