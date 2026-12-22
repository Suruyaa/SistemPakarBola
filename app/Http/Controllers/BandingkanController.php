<?php

namespace App\Http\Controllers;

use App\Services\PrediksiHelperService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BandingkanController extends Controller
{
    public function index(Request $request)
    {
        $pemainList = DB::table('pemain as p')
            ->leftJoin('posisi as pos', 'pos.id', '=', 'p.posisi_asli_id')
            ->orderBy('p.is_dummy')
            ->orderByDesc('p.id')
            ->select('p.id', 'p.nama', 'p.is_dummy', 'pos.nama as posisi_asli_nama')
            ->get();

        $selectedIds = array_values(array_filter(array_map('intval', (array) $request->query('ids', []))));
        $selectedIds = array_slice(array_unique($selectedIds), 0, 3);

        $hasilPemain = [];
        foreach ($selectedIds as $pid) {
            $pemain = DB::table('pemain as p')
                ->leftJoin('posisi as pos', 'pos.id', '=', 'p.posisi_asli_id')
                ->where('p.id', $pid)
                ->select('p.*', 'pos.nama as posisi_asli_nama')
                ->first();
            if (!$pemain) {
                continue;
            }
            $skor = PrediksiHelperService::ambilSkorTerkiniPemain($pid);
            $pred = count($skor) >= 4
                ? PrediksiHelperService::hitungPrediksiLengkap($skor, $pemain, 'resmi')
                : null;
            $hasilPemain[] = [
                'pemain' => $pemain,
                'skor' => $skor,
                'prediksi' => $pred,
            ];
        }

        return view('pages.bandingkan', compact('pemainList', 'selectedIds', 'hasilPemain'));
    }
}
