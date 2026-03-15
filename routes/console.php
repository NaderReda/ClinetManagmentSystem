<?php

use Illuminate\Support\Facades\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
// جدولة الاشعارات كل يوم الساعة 8 صباحا
Schedule::command('appointments:send-reminders')->dailyAt('08:00');
