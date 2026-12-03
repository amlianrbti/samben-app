<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Tandai lowongan yang masa tayangnya habis (jalankan `php artisan schedule:work` saat pengembangan)
Schedule::command('samben:expire-jobs')->hourly();
