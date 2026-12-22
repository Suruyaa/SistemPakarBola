<?php

namespace App\Services;

use InvalidArgumentException;

class InferenceService
{
    public const ATRIBUT_KIPER = ['REFLEKS', 'TANGKAPAN', 'DISTRIBUSI', 'POSITIONING'];
    public const TOTAL_ATRIBUT_NON_KIPER = 13;
    public const TOTAL_ATRIBUT_LENGKAP = 17;

    public static function tentukanKategori(float $persentase): string
    {
        if ($persentase >= 80.0) {
            return 'Sangat Cocok';
        }
        if ($persentase >= 60.0) {
            return 'Cocok';
        }
        if ($persentase >= 40.0) {
            return 'Cukup Cocok';
        }

        return 'Kurang Cocok';
    }

    public static function hitungCertaintyFactor(array $skorPemain, array $daftarAturan): array
    {
        if (count($skorPemain) < 4) {
            throw new InvalidArgumentException('Minimal 4 atribut terisi untuk melakukan inferensi posisi.');
        }

        $hasKiperAttr = false;
        foreach (self::ATRIBUT_KIPER as $attr) {
            if (array_key_exists($attr, $skorPemain)) {
                $hasKiperAttr = true;
                break;
            }
        }

        $totalRelevan = $hasKiperAttr ? self::TOTAL_ATRIBUT_LENGKAP : self::TOTAL_ATRIBUT_NON_KIPER;
        $kelengkapan = round(min(1.0, count($skorPemain) / $totalRelevan), 2);

        $catatan = null;
        if ($kelengkapan < 1.0) {
            $catatan = 'Data belum lengkap, akurasi lebih rendah.';
        }

        $aturanPerPosisi = [];
        $namaPerPosisi = [];

        foreach ($daftarAturan as $r) {
            if (!($r['aktif'] ?? true)) {
                continue;
            }
            if ($r['kode_posisi'] === 'KIPER' && !$hasKiperAttr) {
                continue;
            }
            $aturanPerPosisi[$r['kode_posisi']][] = $r;
            $namaPerPosisi[$r['kode_posisi']] = $r['nama_posisi'];
        }

        $ranking = [];

        foreach ($aturanPerPosisi as $kodePosisi => $rules) {
            usort($rules, fn ($a, $b) => $a['id'] <=> $b['id']);

            $hasilCf = 0.0;
            $rulesTerpicu = [];

            foreach ($rules as $rule) {
                $kodeAttr = $rule['kode_atribut'];
                if (!array_key_exists($kodeAttr, $skorPemain)) {
                    continue;
                }
                $skor = (int) $skorPemain[$kodeAttr];
                $ambang = (int) ($rule['ambang_skor'] ?? 60);
                if ($skor < $ambang) {
                    continue;
                }

                $cfPakar = (float) $rule['cf_pakar'];
                $cfRule = ($skor / 100.0) * $cfPakar;

                if (count($rulesTerpicu) === 0) {
                    $hasilCf = $cfRule;
                } else {
                    $hasilCf = $hasilCf + $cfRule * (1.0 - $hasilCf);
                }

                $rulesTerpicu[] = [
                    'id_aturan' => (int) $rule['id'],
                    'kode_atribut' => $kodeAttr,
                    'skor' => $skor,
                    'ambang' => $ambang,
                    'cf_pakar' => $cfPakar,
                    'cf_rule' => round($cfRule, 4),
                    'cf_kumulatif' => round($hasilCf, 4),
                ];
            }

            if (count($rulesTerpicu) > 0) {
                $persentase = round($hasilCf * 100.0, 1);
                $ranking[] = [
                    'kode' => $kodePosisi,
                    'nama' => $namaPerPosisi[$kodePosisi] ?? $kodePosisi,
                    'persentase' => $persentase,
                    'kategori' => self::tentukanKategori($persentase),
                    'rule_terpicu' => $rulesTerpicu,
                ];
            }
        }

        usort($ranking, fn ($a, $b) => $b['persentase'] <=> $a['persentase']);

        if (count($ranking) === 0) {
            $catatan = 'Profil belum menonjol';
        }

        return [
            'ranking' => $ranking,
            'kelengkapan' => $kelengkapan,
            'catatan' => $catatan,
            'is_kiper_evaluated' => $hasKiperAttr,
        ];
    }
}
