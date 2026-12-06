<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// SKF-NF-07: cadangan basis data otomatis setiap 24 jam (butuh `php artisan schedule:work` atau cron).
Schedule::command('db:cadangkan')->dailyAt('02:00')->withoutOverlapping();
