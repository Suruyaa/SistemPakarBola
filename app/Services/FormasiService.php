<?php

namespace App\Services;

class FormasiService
{

    public static function hungarianMin(array $costMatrix): array
    {
        $nRows = count($costMatrix);
        if ($nRows === 0) {
            return [];
        }
        $nCols = count($costMatrix[0]);
        if ($nCols === 0) {
            return [];
        }

        $transposed = false;
        if ($nRows > $nCols) {
            $transposed = true;
            $newMatrix = [];
            for ($j = 0; $j < $nCols; $j++) {
                $row = [];
                for ($i = 0; $i < $nRows; $i++) {
                    $row[] = $costMatrix[$i][$j];
                }
                $newMatrix[] = $row;
            }
            $costMatrix = $newMatrix;
            [$nRows, $nCols] = [$nCols, $nRows];
        }

        $u = array_fill(0, $nRows + 1, 0.0);
        $v = array_fill(0, $nCols + 1, 0.0);
        $p = array_fill(0, $nCols + 1, 0);
        $way = array_fill(0, $nCols + 1, 0);

        for ($i = 1; $i <= $nRows; $i++) {
            $p[0] = $i;
            $j0 = 0;
            $minv = array_fill(0, $nCols + 1, INF);
            $used = array_fill(0, $nCols + 1, false);

            do {
                $used[$j0] = true;
                $i0 = $p[$j0];
                $delta = INF;
                $j1 = 0;

                for ($j = 1; $j <= $nCols; $j++) {
                    if (!$used[$j]) {
                        $cur = $costMatrix[$i0 - 1][$j - 1] - $u[$i0] - $v[$j];
                        if ($cur < $minv[$j]) {
                            $minv[$j] = $cur;
                            $way[$j] = $j0;
                        }
                        if ($minv[$j] < $delta) {
                            $delta = $minv[$j];
                            $j1 = $j;
                        }
                    }
                }

                for ($j = 0; $j <= $nCols; $j++) {
                    if ($used[$j]) {
                        $u[$p[$j]] += $delta;
                        $v[$j] -= $delta;
                    } else {
                        $minv[$j] -= $delta;
                    }
                }
                $j0 = $j1;
            } while ($p[$j0] !== 0);

            do {
                $j1 = $way[$j0];
                $p[$j0] = $p[$j1];
                $j0 = $j1;
            } while ($j0 !== 0);
        }

        $result = [];
        for ($j = 1; $j <= $nCols; $j++) {
            if ($p[$j] !== 0) {
                $r = $p[$j] - 1;
                $c = $j - 1;
                if ($transposed) {
                    $result[$c] = $r;
                } else {
                    $result[$r] = $c;
                }
            }
        }

        ksort($result);
        return $result;
    }

    public static function selesaikanAutoAssign(array $daftarPemain, array $daftarSlot): array
    {
        $nPemain = count($daftarPemain);
        $nSlot = count($daftarSlot);

        $slotMap = [];
        foreach ($daftarSlot as $s) {
            $slotMap[$s['id_slot']] = [
                'id_slot' => $s['id_slot'],
                'kode_slot' => $s['kode_slot'],
                'kode_posisi' => $s['kode_posisi'],
                'nama_posisi' => $s['nama_posisi'],
                'x' => $s['x'],
                'y' => $s['y'],
                'id_pemain' => null,
                'nama_pemain' => null,
                'foto_path' => null,
                'persentase_cf' => 0.0,
                'ovr' => 0,
            ];
        }

        if ($nPemain === 0 || $nSlot === 0) {
            return [
                'penempatan' => array_values($slotMap),
                'rata_rata_kecocokan' => 0.0,
                'rata_rata_ovr' => 0.0,
                'pemain_tersisa' => array_column($daftarPemain, 'id_pemain'),
            ];
        }

        $costMatrix = [];
        for ($i = 0; $i < $nPemain; $i++) {
            $row = [];
            $p = $daftarPemain[$i];
            for ($j = 0; $j < $nSlot; $j++) {
                $s = $daftarSlot[$j];
                $cf = (float) ($p['cf_per_posisi'][$s['kode_posisi']] ?? 0.0);
                $ovr = (int) ($p['ovr_per_posisi'][$s['kode_posisi']] ?? 0);
                $row[] = -($cf * 1000.0 + (float) $ovr);
            }
            $costMatrix[] = $row;
        }

        $assignments = self::hungarianMin($costMatrix);

        $pemainTerpilih = [];
        $totalCf = 0.0;
        $totalOvr = 0.0;
        $jumlahTerisi = 0;

        foreach ($assignments as $r => $c) {
            $p = $daftarPemain[$r];
            $s = $daftarSlot[$c];
            $cf = (float) ($p['cf_per_posisi'][$s['kode_posisi']] ?? 0.0);
            $ovr = (int) ($p['ovr_per_posisi'][$s['kode_posisi']] ?? 0);

            $slotMap[$s['id_slot']]['id_pemain'] = $p['id_pemain'];
            $slotMap[$s['id_slot']]['nama_pemain'] = $p['nama'];
            $slotMap[$s['id_slot']]['foto_path'] = $p['foto_path'] ?? null;
            $slotMap[$s['id_slot']]['persentase_cf'] = round($cf, 1);
            $slotMap[$s['id_slot']]['ovr'] = $ovr;

            $pemainTerpilih[$p['id_pemain']] = true;
            $totalCf += $cf;
            $totalOvr += $ovr;
            $jumlahTerisi++;
        }

        $pemainTersisa = [];
        foreach ($daftarPemain as $p) {
            if (!isset($pemainTerpilih[$p['id_pemain']])) {
                $pemainTersisa[] = $p['id_pemain'];
            }
        }

        return [
            'penempatan' => array_values($slotMap),
            'rata_rata_kecocokan' => $jumlahTerisi > 0 ? round($totalCf / $jumlahTerisi, 1) : 0.0,
            'rata_rata_ovr' => $jumlahTerisi > 0 ? round($totalOvr / $jumlahTerisi, 1) : 0.0,
            'pemain_tersisa' => $pemainTersisa,
        ];
    }
}
