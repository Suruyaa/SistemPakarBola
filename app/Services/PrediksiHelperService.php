<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PrediksiHelperService
{

    public static function ambilSkorTerkiniPemain(int $idPemain): array
    {
        $rows = DB::table('hasil_atribut as h')
            ->join('atribut as a', 'a.id', '=', 'h.id_atribut')
            ->where('h.id_pemain', $idPemain)
            ->orderByDesc('h.tanggal_tes')
            ->orderByDesc('h.id')
            ->select('a.kode', 'h.skor')
            ->get();

        $skorPemain = [];
        foreach ($rows as $row) {
            if (!array_key_exists($row->kode, $skorPemain)) {
                $skorPemain[$row->kode] = (int) $row->skor;
            }
        }

        return $skorPemain;
    }

    public static function hitungPrediksiLengkap(array $skorPemain, object $pemain, string $mode = 'resmi'): array
    {
        $aturanRows = DB::table('aturan_cf as r')
            ->join('posisi as p', 'p.id', '=', 'r.id_posisi')
            ->join('atribut as a', 'a.id', '=', 'r.id_atribut')
            ->where('r.aktif', true)
            ->select('r.id', 'p.kode as kode_posisi', 'p.nama as nama_posisi', 'a.kode as kode_atribut', 'r.cf_pakar', 'r.ambang_skor', 'r.aktif')
            ->get()
            ->map(fn ($r) => (array) $r)
            ->all();

        $hasilCf = InferenceService::hitungCertaintyFactor($skorPemain, $aturanRows);

        $komposisiRows = DB::table('stat_atribut as sa')
            ->join('stat as s', 's.id', '=', 'sa.id_stat')
            ->join('atribut as a', 'a.id', '=', 'sa.id_atribut')
            ->select('s.kode as kode_stat', 'a.kode as kode_atribut', 'sa.bobot')
            ->get()
            ->map(fn ($r) => (array) $r)
            ->all();

        $bobotOvrRows = DB::table('bobot_ovr as bo')
            ->join('posisi as p', 'p.id', '=', 'bo.id_posisi')
            ->join('stat as s', 's.id', '=', 'bo.id_stat')
            ->select('p.kode as kode_posisi', 's.kode as kode_stat', 'bo.bobot')
            ->get()
            ->map(fn ($r) => (array) $r)
            ->all();

        $ovrCalc = OvrService::hitungSeluruhStatDanOvr($skorPemain, $komposisiRows, $bobotOvrRows);

        $ranking = $hasilCf['ranking'];
        $ovrPerPosisi = $ovrCalc['ovr_per_posisi'];
        $posisiRekomendasi = count($ranking) > 0 ? $ranking[0]['kode'] : null;

        if ($posisiRekomendasi && isset($ovrPerPosisi[$posisiRekomendasi])) {
            $ovrKartu = $ovrPerPosisi[$posisiRekomendasi]['ovr'];
        } else {
            $ovrKartu = 0;
            foreach ($ovrPerPosisi as $info) {
                if ($info['ovr'] > $ovrKartu) {
                    $ovrKartu = $info['ovr'];
                }
            }
        }

        return [
            'id_pemain' => (int) $pemain->id,
            'nama_pemain' => $pemain->nama,
            'foto_path' => $pemain->foto_path,
            'ranking' => $ranking,
            'posisi_rekomendasi' => $posisiRekomendasi,
            'stat_kartu' => $ovrCalc['stats'],
            'ovr_per_posisi' => $ovrPerPosisi,
            'ovr_kartu' => $ovrKartu,
            'kelengkapan' => $hasilCf['kelengkapan'],
            'catatan' => $hasilCf['catatan'],
            'mode' => $mode,
        ];
    }
}
