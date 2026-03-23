<?php

namespace App\Console\Commands;

use App\Http\Controllers\Admin\XmlImportController;
use App\Models\XmlFeed;
use Illuminate\Console\Command;
use Illuminate\Http\Request;

class XmlSyncCommand extends Command
{
    protected $signature = 'xml:sync {--only-active=1 : Sadece aktif feedler}
        {--limit=0 : Maks kaç feed işlenecek (0 = sınırsız)}
        {--stop-on-error=0 : Bir feed hata verirse dur}
    ';

    protected $description = 'Aktif XML feedleri düzenli olarak senkronize eder (chunk chunk).';

    public function handle(): int
    {
        $onlyActive = (int) $this->option('only-active') === 1;
        $limit = (int) $this->option('limit');
        $stopOnError = (int) $this->option('stop-on-error') === 1;

        $feedsQuery = XmlFeed::query();
        if ($onlyActive) {
            $feedsQuery->where('is_active', true);
        }

        if ($limit > 0) {
            $feedsQuery->limit($limit);
        }

        $feeds = $feedsQuery->get();
        if ($feeds->isEmpty()) {
            $this->info('İşlenecek aktif XML feed bulunamadı.');
            return self::SUCCESS;
        }

        $controller = app(XmlImportController::class);

        foreach ($feeds as $feed) {
            $this->line("Feed: {$feed->id} / {$feed->name}");

            // Admin panelindeki "Zamanlayıcı aralığı (dakika)" — son aktarımdan beri yeterli süre geçmeden atla
            $interval = (int) ($feed->sync_interval_minutes ?? 30);
            $interval = max(15, min(1440, $interval));
            if ($feed->last_import_at) {
                $dueAt = $feed->last_import_at->copy()->addMinutes($interval);
                if ($dueAt->isFuture()) {
                    $this->comment("  Atlandı: son aktarımdan sonra {$interval} dk dolmadı (sıradaki: {$dueAt->toDateTimeString()}).");

                    continue;
                }
            }

            try {
                $startResponse = $controller->startImport($feed);
                $startData = $startResponse->getData(true);
                $total = (int) ($startData['total'] ?? 0);

                if ($total <= 0) {
                    $this->warn("Feed için XML ürün sayısı 0: {$feed->id}");
                    continue;
                }

                $offset = 0;
                $maxIterations = (int) ceil($total / 100) + 2;

                for ($i = 0; $i < $maxIterations; $i++) {
                    $req = Request::create('/', 'POST', ['offset' => $offset]);
                    $chunkResponse = $controller->processChunk($req, $feed);
                    $chunkData = $chunkResponse->getData(true);

                    $offset = (int) ($chunkData['current'] ?? ($offset + 100));
                    $finished = (bool) ($chunkData['finished'] ?? false);

                    $inserted = (int) ($chunkData['inserted'] ?? 0);
                    $updated = (int) ($chunkData['updated'] ?? 0);
                    $skippedNoPk = (int) ($chunkData['skipped_no_pk'] ?? 0);

                    $this->line("  Chunk {$i}: current={$offset}, inserted={$inserted}, updated={$updated}, skipped_no_pk={$skippedNoPk}");

                    if ($finished) {
                        break;
                    }
                }
            } catch (\Throwable $e) {
                $this->error("Feed import hatası (id={$feed->id}): " . $e->getMessage());

                if ($stopOnError) {
                    return self::FAILURE;
                }
            }
        }

        $this->info('xml:sync tamamlandı.');
        return self::SUCCESS;
    }
}

