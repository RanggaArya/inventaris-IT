<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Console\Commands\SendPeminjamanH3Reminder;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
Schedule::command(SendPeminjamanH3Reminder::class)
    ->everyMinute()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();
