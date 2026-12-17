<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    // Désactive automatiquement les badges magnétiques des passages 5 minutes après expires_at
    DB::table('magnetic_cards')
        ->where('stay_type', 'hourly')
        ->where('is_active', 1)
        ->where('expires_at', '<=', now()->subMinutes(5))
        ->update([
            'is_active'  => 0,
            'updated_at' => now(),
        ]);
})->everyMinute();

Schedule::command('rooms:release-expired')->hourly();
// Schedule::command('db:backup')->dailyAt('23:55');
Schedule::command('hotel:backup --keep=60')->dailyAt('02:00');

Schedule::command('tickets:cleanup')->dailyAt('03:00');

\Illuminate\Support\Facades\Schedule::command('fx:sync-rates')->dailyAt('07:00');
