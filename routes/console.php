<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Auto-delete data hasil yang lebih dari 90 hari, dijalankan setiap hari jam 02:00
Schedule::command('hasil:delete-old')->dailyAt('02:00');
