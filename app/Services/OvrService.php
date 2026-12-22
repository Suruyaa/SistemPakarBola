<?php

namespace App\Services;

class OvrService
{
    public const STAT_OUTFIELD = ['PAC', 'SHO', 'PAS', 'DRI', 'DEF', 'PHY'];
    public const STAT_KIPER = ['DIV', 'HAN', 'KIC', 'REF', 'SPD', 'POS'];

    public static function hitungStatKartu(array $skorPemain, array $daftarKomposisi): array
    {
        $komposisiPerStat = [];
        foreach ($daftarKomposisi as $k) {
            $komposisiPerStat[$k['kode_stat']][] = $k;
        }

        $hasilStats = [];
        foreach ($komposisiPerStat as $kodeStat => $items) {
            $totalPembilang = 0.0;
            $totalPenyebut = 0.0;

            foreach ($items as $item) {
                if (array_key_exists($item['kode_atribut'], $skorPemain)) {
                    $skor = $skorPemain[$item['kode_atribut']];
                    $bobot = (float) $item['bobot'];
                    $totalPembilang += $skor * $bobot;
                    $totalPenyebut += $bobot;
                }
            }

            $hasilStats[$kodeStat] = $totalPenyebut > 0
                ? KonversiService::roundHalfUp($totalPembilang / $totalPenyebut)
                : null;
        }

        return $hasilStats;
    }

    public static function hitungOvrPerPosisi(array $statsTerhitung, array $daftarBobotOvr): array
    {
        $bobotPerPosisi = [];
        foreach ($daftarBobotOvr as $b) {
            $bobotPerPosisi[$b['kode_posisi']][] = $b;
        }

        $hasilOvr = [];
        foreach ($bobotPerPosisi as $kodePosisi => $bobotList) {
            $totalBobotPosisi = 0.0;
            $totalPembilang = 0.0;
            $totalBobotTersedia = 0.0;

            foreach ($bobotList as $b) {
                $bobot = (float) $b['bobot'];
                $totalBobotPosisi += $bobot;
                $statVal = $statsTerhitung[$b['kode_stat']] ?? null;
                if ($statVal !== null) {
                    $totalPembilang += $statVal * $bobot;
                    $totalBobotTersedia += $bobot;
                }
            }

            $ovrFinal = $totalBobotTersedia > 0
                ? KonversiService::roundHalfUp($totalPembilang / $totalBobotTersedia)
                : 0;

            $rasioBobot = $totalBobotPosisi > 0 ? ($totalBobotTersedia / $totalBobotPosisi) : 0.0;

            $hasilOvr[$kodePosisi] = [
                'ovr' => $ovrFinal,
                'perkiraan' => $rasioBobot < 0.50,
                'bobot_terpenuhi' => round($rasioBobot, 2),
            ];
        }

        return $hasilOvr;
    }

    public static function hitungSeluruhStatDanOvr(
        array $skorPemain,
        array $daftarKomposisi,
        array $daftarBobotOvr
    ): array {
        $stats = self::hitungStatKartu($skorPemain, $daftarKomposisi);
        $ovrPerPosisi = self::hitungOvrPerPosisi($stats, $daftarBobotOvr);

        return [
            'stats' => $stats,
            'ovr_per_posisi' => $ovrPerPosisi,
        ];
    }
}
