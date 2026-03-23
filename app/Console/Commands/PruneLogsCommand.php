<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PruneLogsCommand extends Command
{
    protected $signature = 'log:prune-custom
        {--days=14 : Log dosyalarının kaç gün sonra silineceği}
        {--max-total-mb=200 : storage/logs toplam boyutu bu değeri geçerse en eskilerden sil}
        {--dry-run : Dosyaları silmeden sadece raporla}';

    protected $description = 'storage/logs içindeki eski log dosyalarını temizler';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $maxTotalMb = (int) $this->option('max-total-mb');
        $dryRun = (bool) $this->option('dry-run');

        $dir = storage_path('logs');
        if (! File::exists($dir)) {
            $this->info('storage/logs bulunamadı.');
            return self::SUCCESS;
        }

        // Sadece log benzeri dosyaları hedefle (laravel.log, laravel-YYYY-MM-DD.log vb.)
        $files = collect(File::allFiles($dir))
            ->filter(function ($file) {
                $name = $file->getFilename();
                return preg_match('/\.log(\..+)?$/u', (string) $name) === 1;
            })
            ->map(function ($file) {
                return [
                    'path' => $file->getPathname(),
                    'name' => $file->getFilename(),
                    'mtime' => File::lastModified($file->getPathname()),
                    'size' => File::size($file->getPathname()),
                ];
            })
            ->sortBy('mtime')
            ->values();

        if ($files->isEmpty()) {
            $this->info('Silinecek log yok.');
            return self::SUCCESS;
        }

        $deleted = 0;
        $deletedBytes = 0;
        $cutoffTs = time() - ($days * 86400);

        // Yaşa göre sil.
        $kept = $files->reject(function ($f) use ($cutoffTs) {
            return $f['mtime'] < $cutoffTs;
        });

        $toDeleteByAge = $files->filter(function ($f) use ($cutoffTs) {
            return $f['mtime'] < $cutoffTs;
        });

        foreach ($toDeleteByAge as $f) {
            if ($dryRun) {
                $this->line('[dry-run] silinecek: ' . $f['name']);
                continue;
            }
            if (@unlink($f['path'])) {
                $deleted++;
                $deletedBytes += (int) $f['size'];
            }
        }

        // Boyuta göre sil.
        $remainingTotalBytes = $kept->sum('size');
        $maxTotalBytes = max(0, $maxTotalMb) * 1024 * 1024;

        $toDeleteBySize = collect();
        if ($maxTotalBytes > 0 && $remainingTotalBytes > $maxTotalBytes) {
            // $kept, mtime'a göre sıralı olduğu için en eskilerden gidiyoruz.
            $running = $remainingTotalBytes;
            foreach ($kept as $f) {
                if ($running <= $maxTotalBytes) {
                    break;
                }
                $toDeleteBySize->push($f);
                $running -= (int) $f['size'];
            }
        }

        foreach ($toDeleteBySize as $f) {
            if ($dryRun) {
                $this->line('[dry-run] (boyuta göre) silinecek: ' . $f['name']);
                continue;
            }
            if (@unlink($f['path'])) {
                $deleted++;
                $deletedBytes += (int) $f['size'];
            }
        }

        $this->info(sprintf(
            'Log prune tamamlandı. Silinen: %d dosya, yaklaşık %s MB.',
            $deleted,
            number_format($deletedBytes / (1024 * 1024), 2, '.', '')
        ));

        return self::SUCCESS;
    }
}

