<?php

namespace App\Http\Controllers;

use App\Services\FormasiService;
use App\Services\PrediksiHelperService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TimController extends Controller
{
    public function index()
    {
        $formasiList = DB::table('formasi')->orderBy('id')->get();
        $slots = DB::table('formasi_slot as fs')
            ->join('posisi as p', 'p.id', '=', 'fs.id_posisi')
            ->orderBy('fs.id_formasi')
            ->orderBy('fs.urutan')
            ->select('fs.*', 'p.kode as kode_posisi', 'p.nama as nama_posisi')
            ->get()
            ->groupBy('id_formasi');

        $pemainList = DB::table('pemain as p')
            ->leftJoin('posisi as pos', 'pos.id', '=', 'p.posisi_asli_id')
            ->leftJoin('tim as t', 't.id', '=', 'p.id_tim')
            ->orderBy('p.is_dummy')
            ->orderByDesc('p.id')
            ->select('p.id', 'p.nama', 'p.foto_path', 'p.is_dummy', 'pos.nama as posisi_asli_nama', 't.nama as nama_klub')
            ->get();

        $posisiList = DB::table('posisi')->orderBy('id')->get();

        $timTersimpan = DB::table('tim as t')
            ->join('formasi as f', 'f.id', '=', 't.id_formasi')
            ->whereNull('t.fotmob_id')
            ->orderByDesc('t.id')
            ->select('t.*', 'f.nama as nama_formasi')
            ->get();

        $timPemainMap = DB::table('tim_pemain as tp')
            ->join('pemain as p', 'p.id', '=', 'tp.id_pemain')
            ->whereIn('tp.id_tim', $timTersimpan->pluck('id'))
            ->select('tp.id_tim', 'tp.id_slot', 'tp.id_pemain', 'p.nama as nama_pemain', 'p.foto_path')
            ->get()
            ->groupBy('id_tim');

        return view('pages.tim.index', compact('formasiList', 'slots', 'pemainList', 'posisiList', 'timTersimpan', 'timPemainMap'));
    }

    public function storeFormasi(Request $request)
    {
        $v = $request->validate([
            'nama' => 'required|string|min:2|max:100|unique:formasi,nama',
            'slots' => 'required|array|size:11',
            'slots.*.kode_slot' => 'required|string|max:10',
            'slots.*.id_posisi' => 'required|integer|exists:posisi,id',
            'slots.*.x' => 'required|integer|min:0|max:100',
            'slots.*.y' => 'required|integer|min:0|max:100',
        ]);

        $idFormasi = DB::transaction(function () use ($v) {
            $id = DB::table('formasi')->insertGetId(['nama' => trim($v['nama'])]);
            $rows = [];
            foreach ($v['slots'] as $idx => $s) {
                $rows[] = [
                    'id_formasi' => $id,
                    'kode_slot' => $s['kode_slot'],
                    'id_posisi' => $s['id_posisi'],
                    'x' => $s['x'],
                    'y' => $s['y'],
                    'urutan' => $idx + 1,
                ];
            }
            DB::table('formasi_slot')->insert($rows);
            return $id;
        });

        return response()->json(['id' => $idFormasi, 'nama' => $v['nama']], 201);
    }

    public function autoAssign(Request $request)
    {
        $validated = $request->validate([
            'id_formasi' => 'required|integer|exists:formasi,id',
            'id_pemain' => 'required|array|min:1',
            'id_pemain.*' => 'integer',
        ]);

        $formasi = DB::table('formasi')->where('id', $validated['id_formasi'])->first();
        $slotsDb = DB::table('formasi_slot as fs')
            ->join('posisi as p', 'p.id', '=', 'fs.id_posisi')
            ->where('fs.id_formasi', $formasi->id)
            ->orderBy('fs.urutan')
            ->orderBy('fs.id')
            ->select('fs.id as id_slot', 'fs.kode_slot', 'p.kode as kode_posisi', 'p.nama as nama_posisi', 'fs.x', 'fs.y', 'fs.urutan')
            ->get()
            ->map(fn ($s) => (array) $s)
            ->all();

        $idUnik = array_values(array_unique($validated['id_pemain']));
        $daftarPemainProfil = [];

        foreach ($idUnik as $pid) {
            $pemain = DB::table('pemain')->where('id', $pid)->first();
            if (!$pemain) {
                continue;
            }
            $skor = PrediksiHelperService::ambilSkorTerkiniPemain((int) $pemain->id);
            if (count($skor) < 4) {
                $daftarPemainProfil[] = [
                    'id_pemain' => (int) $pemain->id,
                    'nama' => $pemain->nama,
                    'foto_path' => $pemain->foto_path,
                    'cf_per_posisi' => [],
                    'ovr_per_posisi' => [],
                ];
                continue;
            }
            $pred = PrediksiHelperService::hitungPrediksiLengkap($skor, $pemain, 'resmi');
            $cfMap = [];
            foreach ($pred['ranking'] as $r) {
                $cfMap[$r['kode']] = $r['persentase'];
            }
            $ovrMap = [];
            foreach ($pred['ovr_per_posisi'] as $k => $v) {
                $ovrMap[$k] = $v['ovr'];
            }
            $daftarPemainProfil[] = [
                'id_pemain' => (int) $pemain->id,
                'nama' => $pemain->nama,
                'foto_path' => $pemain->foto_path,
                'cf_per_posisi' => $cfMap,
                'ovr_per_posisi' => $ovrMap,
            ];
        }

        if (empty($daftarPemainProfil)) {
            return response()->json(['detail' => 'Tidak ada pemain valid yang dapat dialokasikan.'], 422);
        }

        $hasil = FormasiService::selesaikanAutoAssign($daftarPemainProfil, $slotsDb);

        return response()->json([
            'id_formasi' => (int) $formasi->id,
            'nama_formasi' => $formasi->nama,
            'penempatan' => $hasil['penempatan'],
            'rata_rata_kecocokan' => $hasil['rata_rata_kecocokan'],
            'rata_rata_ovr' => $hasil['rata_rata_ovr'],
            'pemain_tersisa' => $hasil['pemain_tersisa'],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|min:2|max:100',
            'id_formasi' => 'required|integer|exists:formasi,id',
            'penempatan' => 'required|array',
            'penempatan.*.id_slot' => 'required|integer',
            'penempatan.*.id_pemain' => 'required|integer',
        ]);

        $idTim = DB::transaction(function () use ($validated) {
            $id = DB::table('tim')->insertGetId([
                'nama' => trim($validated['nama']),
                'id_formasi' => $validated['id_formasi'],
                'dibuat_pada' => now(),
            ]);

            $rows = [];
            foreach ($validated['penempatan'] as $item) {
                $rows[] = [
                    'id_tim' => $id,
                    'id_slot' => $item['id_slot'],
                    'id_pemain' => $item['id_pemain'],
                ];
            }
            if (!empty($rows)) {
                DB::table('tim_pemain')->insert($rows);
            }

            return $id;
        });

        return response()->json(['id' => $idTim, 'message' => 'Susunan tim berhasil disimpan.'], 201);
    }

    public function destroy(int $id)
    {
        DB::table('tim')->where('id', $id)->delete();

        return response()->json(['message' => 'Tim dihapus.']);
    }
}
