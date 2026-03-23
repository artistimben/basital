<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Komutları açıkça kaydediyoruz.
     * (Bu proje yapısında app/Console/Kernel.php yoktu; scheduler bu sayede aktif olur.)
     */
    protected $commands = [
        \App\Console\Commands\PruneLogsCommand::class,
        \App\Console\Commands\XmlSyncCommand::class,
        \App\Console\Commands\PruneOperationalDataCommand::class,
    ];

    /**
     * Scheduler işleri.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Log dosyaları hem gün bazında dönsün hem de belirli aralıklarda temizlensin.
        // Dışarıdan `php artisan schedule:run` her dakika çalıştırılmalı.
        $schedule
            ->command('log:prune-custom --days=14 --max-total-mb=200')
            ->dailyAt('03:15')
            ->withoutOverlapping();
    }
}

