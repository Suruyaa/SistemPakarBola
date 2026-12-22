<?php

namespace App\Console\Commands;

use App\Services\FotmobService;
use Illuminate\Console\Command;

class SyncAllTeamsCommand extends Command
{
    protected $signature = 'tim:sync-all {--delay=12000 : Jeda milidetik antar klub} {--only-missing : Hanya sinkronkan klub yang belum masuk database}';
    protected $description = 'Sinkronkan seluruh 49 klub Eropa & Indonesia dari TheSportsDB ke database MySQL';

    public function handle(): int
    {
        $clubs = FotmobService::TOP_FOTMOB_CLUBS;
        $delayMs = (int) $this->option('delay');
        $onlyMissing = (bool) $this->option('only-missing');

        $existingIds = $onlyMissing
            ? \Illuminate\Support\Facades\DB::table('tim')->whereNotNull('fotmob_id')->pluck('fotmob_id')->all()
            : [];

        $total = count($clubs);
        $ok = 0;
        $skipped = 0;
        $totalPlayers = 0;
        $failed = [];

        $this->info("Memulai sinkronisasi {$total} klub" . ($onlyMissing ? ' (mode --only-missing)' : '') . '...');

        foreach ($clubs as $idx => $c) {
            $num = $idx + 1;
            if ($onlyMissing && in_array($c['id'], $existingIds, true)) {
                $skipped++;
                continue;
            }
            $attempt = 0;
            $synced = false;

            while ($attempt < 3 && !$synced) {
                $attempt++;
                try {
                    $res = FotmobService::syncTeamAndPlayers($c['id']);
                    $cnt = $res['players_count'] ?? 0;
                    $ok++;
                    $totalPlayers += $cnt;
                    $synced = true;
                    $this->line("[{$num}/{$total}] OK: {$res['club_name']} ({$cnt} pemain)");
                } catch (\Throwable $e) {
                    $msg = $e->getMessage();
                    if ($attempt < 3 && str_contains(strtolower($msg), 'rate limit')) {
                        $this->warn("[{$num}/{$total}] Rate limit pada {$c['nama']}, menunggu 75 detik...");
                        sleep(75);
                    } else {
                        $failed[] = "{$c['nama']} ({$msg})";
                        $this->error("[{$num}/{$total}] GAGAL: {$c['nama']} - {$msg}");
                        break;
                    }
                }
            }

            if ($num < $total && $delayMs > 0) {
                usleep($delayMs * 1000);
            }
        }

        $this->newLine();
        $this->info("Selesai! Berhasil: {$ok}, Dilewati: {$skipped}, Total Pemain Baru: {$totalPlayers}, Gagal: " . count($failed));

        return self::SUCCESS;
    }
}
