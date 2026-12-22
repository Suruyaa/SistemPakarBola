<?php

namespace App\Http\Controllers;

use App\Services\KonversiService;
use App\Services\PrediksiHelperService;
use Illuminate\Support\Facades\DB;

class PengujianController extends Controller
{
    public static function autoSeedDummyJikaKosong(): void
    {
        if (DB::table('pemain')->where('is_dummy', true)->count() > 0) {
            return;
        }

        $filePath = database_path('seeders/data/dummy_pemain.json');
        if (!is_file($filePath)) {
            return;
        }

        $dataDummy = json_decode(file_get_contents($filePath), true);
        if (!is_array($dataDummy)) {
            return;
        }

        $posisiMap = DB::table('posisi')->pluck('id', 'kode')->toArray();
        $atributDb = DB::table('atribut')->get()->keyBy('kode');
        $today = now()->toDateString();

        DB::transaction(function () use ($dataDummy, $posisiMap, $atributDb, $today) {
            foreach ($dataDummy as $item) {
                $nama = $item['nama'] ?? null;
                if (!$nama) {
                    continue;
                }
                $ada = DB::table('pemain')->where('nama', $nama)->where('is_dummy', true)->exists();
                if ($ada) {
                    continue;
                }

                $posId = $posisiMap[$item['posisi_asli'] ?? ''] ?? null;
                $idPemain = DB::table('pemain')->insertGetId([
                    'nama' => $nama,
                    'kaki_dominan' => $item['kaki_dominan'] ?? 'kanan',
                    'foto_path' => $item['foto_path'] ?? null,
                    'is_dummy' => true,
                    'persetujuan_data' => true,
                    'posisi_asli_id' => $posId,
                    'dibuat_pada' => now(),
                ]);

                $rows = [];
                foreach (($item['hasil'] ?? []) as $attrKode => $nilai) {
                    if (!isset($atributDb[$attrKode])) {
                        continue;
                    }
                    $attr = $atributDb[$attrKode];
                    $skor = KonversiService::konversiNilaiKeSkor(
                        (float) $nilai,
                        (float) $attr->nilai_skor_1,
                        (float) $attr->nilai_skor_99,
                        (float) $attr->nilai_valid_min,
                        (float) $attr->nilai_valid_maks
                    );
                    $rows[] = [
                        'id_pemain' => $idPemain,
                        'id_atribut' => $attr->id,
                        'nilai_mentah' => (float) $nilai,
                        'skor' => $skor,
                        'tanggal_tes' => $today,
                        'dibuat_pada' => now(),
                    ];
                }
                if (!empty($rows)) {
                    DB::table('hasil_atribut')->insert($rows);
                }
            }
        });
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $sumber = (string) $request->query('sumber', 'benchmark');
        $data = self::hitungAkurasi($sumber);

        return view('pages.pengujian', $data);
    }

    public static function hitungAkurasi(string $sumber = 'benchmark'): array
    {
        if ($sumber !== 'fotmob') {
            self::autoSeedDummyJikaKosong();
        }

        $posisiList = DB::table('posisi')->orderBy('id')->get();
        $kodePosisiList = $posisiList->pluck('kode')->all();

        $confusionMatrix = [];
        foreach ($kodePosisiList as $asli) {
            $confusionMatrix[$asli] = array_fill_keys($kodePosisiList, 0);
        }

        $query = DB::table('pemain as p')
            ->join('posisi as pos', 'pos.id', '=', 'p.posisi_asli_id')
            ->whereNotNull('p.posisi_asli_id')
            ->select('p.*', 'pos.kode as posisi_asli_kode', 'pos.nama as posisi_asli_nama');

        if ($sumber === 'fotmob') {
            $query->whereNotNull('p.fotmob_id');
        } else {
            $query->where('p.is_dummy', true);
        }

        $pemainTarget = $query->get();

        $totalDiuji = 0;
        $benarTop1 = 0;
        $benarTop2 = 0;
        $daftarSalah = [];
        $detailHasil = [];

        foreach ($pemainTarget as $pemain) {
            $skor = PrediksiHelperService::ambilSkorTerkiniPemain((int) $pemain->id);
            if (count($skor) < 4) {
                continue;
            }

            $pred = PrediksiHelperService::hitungPrediksiLengkap($skor, $pemain, 'resmi');
            $ranking = $pred['ranking'];
            $top1 = $ranking[0]['kode'] ?? null;
            $top2 = $ranking[1]['kode'] ?? null;
            $asli = $pemain->posisi_asli_kode;

            $totalDiuji++;
            $cocokTop1 = ($top1 === $asli);
            $cocokTop2 = ($top1 === $asli) || ($top2 === $asli);

            if ($cocokTop1) {
                $benarTop1++;
            } else {
                $daftarSalah[] = [
                    'nama' => $pemain->nama,
                    'posisi_asli' => $asli,
                    'prediksi_top1' => $top1 ?? '-',
                    'persentase_top1' => $ranking[0]['persentase'] ?? 0,
                    'prediksi_top2' => $top2 ?? '-',
                ];
            }
            if ($cocokTop2) {
                $benarTop2++;
            }

            if ($top1 && isset($confusionMatrix[$asli][$top1])) {
                $confusionMatrix[$asli][$top1]++;
            }

            $detailHasil[] = [
                'id' => $pemain->id,
                'nama' => $pemain->nama,
                'posisi_asli' => $asli,
                'top1' => $top1 ?? '-',
                'persentase_top1' => $ranking[0]['persentase'] ?? 0,
                'top2' => $top2 ?? '-',
                'persentase_top2' => $ranking[1]['persentase'] ?? 0,
                'cocok_top1' => $cocokTop1,
                'cocok_top2' => $cocokTop2,
            ];
        }

        $akurasiTop1 = $totalDiuji > 0 ? round(($benarTop1 / $totalDiuji) * 100, 1) : 0.0;
        $akurasiTop2 = $totalDiuji > 0 ? round(($benarTop2 / $totalDiuji) * 100, 1) : 0.0;

        return [
            'sumber' => $sumber,
            'posisiList' => $posisiList,
            'kodePosisiList' => $kodePosisiList,
            'confusionMatrix' => $confusionMatrix,
            'totalDiuji' => $totalDiuji,
            'benarTop1' => $benarTop1,
            'benarTop2' => $benarTop2,
            'akurasiTop1' => $akurasiTop1,
            'akurasiTop2' => $akurasiTop2,
            'daftarSalah' => $daftarSalah,
            'detailHasil' => $detailHasil,
        ];
    }
}
