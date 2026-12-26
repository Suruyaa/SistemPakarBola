<?php

namespace App\Console\Commands;

use App\Services\FotmobService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncPlayerPhotosCommand extends Command
{
    protected $signature = 'pemain:sync-photos {--all : Perbarui semua pemain termasuk yang sudah memiliki foto} {--update-seeders : Simpan hasil foto ke file seeder JSON}';
    protected $description = 'Ambil dan lengkapi URL foto headshot pemain dari FotMob & Wikipedia secara paralel';

    public function handle(): int
    {
        $query = DB::table('pemain as p')
            ->leftJoin('tim as t', 't.id', '=', 'p.id_tim')
            ->select('p.id', 'p.nama', 'p.foto_path', 'p.is_dummy', 't.fotmob_id as team_fotmob_id', 't.nama as team_nama');

        if (!$this->option('all')) {
            $query->where(function ($q) {
                $q->whereNull('p.foto_path')->orWhere('p.foto_path', '');
            });
        }

        $players = $query->orderBy('p.id')->get();
        $total = $players->count();
        $this->info("Memproses foto untuk {$total} pemain...");

        $updated = 0;
        $batchSize = 60;

        foreach ($players->chunk($batchSize) as $chunkIndex => $chunk) {
            $items = [];
            foreach ($chunk as $p) {
                $items[$p->id] = [
                    'name' => $p->nama,
                    'team_id' => (int) ($p->team_fotmob_id ?? 0),
                    'team_name' => (string) ($p->team_nama ?? ''),
                ];
            }

            $resolved = FotmobService::resolvePlayerPhotoUrlsBatch($items);
            foreach ($resolved as $pid => $url) {
                if (strlen($url) > 255) {
                    continue;
                }
                DB::table('pemain')->where('id', $pid)->update(['foto_path' => $url]);
                $updated++;
            }

            $processed = min($total, ($chunkIndex + 1) * $batchSize);
            $this->line("  [{$processed}/{$total}] ditemukan={$updated}");
        }

        if ($this->option('update-seeders')) {
            $this->updateSeederFiles();
        }

        $totalNow = DB::table('pemain')->whereNotNull('foto_path')->where('foto_path', '!=', '')->count();
        $totalAll = DB::table('pemain')->count();
        $this->info("Selesai! Diperbarui: {$updated}. Total berfoto sekarang: {$totalNow} / {$totalAll}.");

        return self::SUCCESS;
    }

    private function updateSeederFiles(): void
    {
        $photoByName = DB::table('pemain')
            ->whereNotNull('foto_path')
            ->where('foto_path', '!=', '')
            ->pluck('foto_path', 'nama')
            ->toArray();

        $indoPath = database_path('seeders/data/liga_indonesia_squads.json');
        if (is_file($indoPath)) {
            $indo = json_decode((string) file_get_contents($indoPath), true);
            if (is_array($indo)) {
                $indoUpdated = 0;
                foreach ($indo as $clubId => &$squad) {
                    foreach ($squad as &$p) {
                        $name = $p['name'] ?? '';
                        if (empty($p['photo_url']) && isset($photoByName[$name])) {
                            $p['photo_url'] = $photoByName[$name];
                            $indoUpdated++;
                        }
                    }
                }
                unset($squad, $p);
                file_put_contents($indoPath, json_encode($indo, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                $this->info("Updated liga_indonesia_squads.json (+{$indoUpdated} foto).");
            }
        }

        $dummyPath = database_path('seeders/data/dummy_pemain.json');
        if (is_file($dummyPath)) {
            $dummy = json_decode((string) file_get_contents($dummyPath), true);
            if (is_array($dummy)) {
                $dummyUpdated = 0;
                foreach ($dummy as &$p) {
                    $name = $p['nama'] ?? '';
                    if (empty($p['foto_path']) && isset($photoByName[$name])) {
                        $p['foto_path'] = $photoByName[$name];
                        $dummyUpdated++;
                    }
                }
                unset($p);
                file_put_contents($dummyPath, json_encode($dummy, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                $this->info("Updated dummy_pemain.json (+{$dummyUpdated} foto).");
            }
        }
    }
}
