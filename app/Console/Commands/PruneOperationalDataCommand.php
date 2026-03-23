<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PruneOperationalDataCommand extends Command
{
    protected $signature = 'data:prune-operational
        {--sessions-days=30 : Session kayıtlarını kaç günden sonra sil}
        {--cache-days=7 : Cache kayıtlarını kaç günden sonra sil}
        {--jobs-days=7 : jobs/failed_jobs kayıtlarını kaç günden sonra sil}
        {--dry-run : Sadece kaç kayıt silineceğini göster, silme yapma}';

    protected $description = 'Operasyonel tablolarda biriken geçici verileri temizler.';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $sessionsDays = max(1, (int) $this->option('sessions-days'));
        $cacheDays = max(1, (int) $this->option('cache-days'));
        $jobsDays = max(1, (int) $this->option('jobs-days'));

        $deleted = 0;
        $this->info($dryRun ? 'Dry-run modu: veri silinmeyecek.' : 'Temizlik başlatıldı.');

        // sessions.last_activity unix timestamp
        if (Schema::hasTable('sessions') && Schema::hasColumn('sessions', 'last_activity')) {
            $sessionCutoff = now()->subDays($sessionsDays)->timestamp;
            $query = DB::table('sessions')->where('last_activity', '<', $sessionCutoff);
            $count = (clone $query)->count();
            $this->line("sessions: {$count} kayıt aday.");
            if (! $dryRun && $count > 0) {
                $deleted += $query->delete();
            }
        }

        // cache.expiration unix timestamp
        if (Schema::hasTable('cache') && Schema::hasColumn('cache', 'expiration')) {
            $cacheCutoff = now()->subDays($cacheDays)->timestamp;
            $query = DB::table('cache')->where('expiration', '<', $cacheCutoff);
            $count = (clone $query)->count();
            $this->line("cache: {$count} kayıt aday.");
            if (! $dryRun && $count > 0) {
                $deleted += $query->delete();
            }
        }

        // jobs.created_at unix timestamp (laravel default)
        if (Schema::hasTable('jobs') && Schema::hasColumn('jobs', 'created_at')) {
            $jobsCutoff = now()->subDays($jobsDays)->timestamp;
            $query = DB::table('jobs')->where('created_at', '<', $jobsCutoff);
            $count = (clone $query)->count();
            $this->line("jobs: {$count} kayıt aday.");
            if (! $dryRun && $count > 0) {
                $deleted += $query->delete();
            }
        }

        // failed_jobs.failed_at datetime
        if (Schema::hasTable('failed_jobs') && Schema::hasColumn('failed_jobs', 'failed_at')) {
            $failedCutoff = Carbon::now()->subDays($jobsDays);
            $query = DB::table('failed_jobs')->where('failed_at', '<', $failedCutoff);
            $count = (clone $query)->count();
            $this->line("failed_jobs: {$count} kayıt aday.");
            if (! $dryRun && $count > 0) {
                $deleted += $query->delete();
            }
        }

        if ($dryRun) {
            $this->info('Dry-run tamamlandı.');
            return self::SUCCESS;
        }

        $this->info("Temizlik tamamlandı. Silinen toplam kayıt: {$deleted}");

        return self::SUCCESS;
    }
}

