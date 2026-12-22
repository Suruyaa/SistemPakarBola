<?php

namespace App\Http\Controllers;

use App\Services\FotoService;
use App\Services\KonversiService;
use App\Services\PrediksiHelperService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PemainController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $tampilkanDummy = $request->boolean('dummy', false);
        $posisiId = $request->query('posisi_id');

        $query = DB::table('pemain as p')
            ->leftJoin('posisi as pos', 'pos.id', '=', 'p.posisi_asli_id')
            ->select('p.*', 'pos.nama as posisi_asli_nama', 'pos.kode as posisi_asli_kode');

        if ($q !== '') {
            $query->where('p.nama', 'like', "%{$q}%");
        }
        $query->where('p.is_dummy', $tampilkanDummy);

        if ($posisiId) {
            $query->where('p.posisi_asli_id', (int) $posisiId);
        }

        $pemain = $query->orderByDesc('p.id')->paginate(12)->withQueryString();
        $posisiList = DB::table('posisi')->orderBy('id')->get();

        return view('pages.pemain.index', compact('pemain', 'posisiList', 'q', 'tampilkanDummy', 'posisiId'));
    }

    public function create()
    {
        $atribut = DB::table('atribut')->orderBy('urutan')->get();
        $posisiList = DB::table('posisi')->orderBy('id')->get();

        return view('pages.pemain.create', compact('atribut', 'posisiList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|min:2|max:100',
            'kaki_dominan' => 'nullable|in:kiri,kanan,keduanya',
            'posisi_asli_id' => 'nullable|integer|exists:posisi,id',
            'persetujuan_data' => 'accepted',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'atribut' => 'required|array',
        ], [
            'persetujuan_data.accepted' => 'Persetujuan pemrosesan data pribadi wajib disetujui.',
            'nama.required' => 'Nama pemain wajib diisi.',
            'nama.min' => 'Nama pemain minimal 2 karakter.',
        ]);

        $atributDb = DB::table('atribut')->get()->keyBy('kode');
        $inputAtribut = $request->input('atribut', []);

        $nilaiValidSiap = [];
        foreach ($inputAtribut as $kode => $rawVal) {
            if ($rawVal === null || $rawVal === '') {
                continue;
            }
            if (!isset($atributDb[$kode])) {
                continue;
            }
            $attr = $atributDb[$kode];
            try {
                $skor = KonversiService::konversiNilaiKeSkor(
                    (float) $rawVal,
                    (float) $attr->nilai_skor_1,
                    (float) $attr->nilai_skor_99,
                    (float) $attr->nilai_valid_min,
                    (float) $attr->nilai_valid_maks
                );
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(["atribut.{$kode}" => "{$attr->nama}: {$e->getMessage()}"]);
            }
            $nilaiValidSiap[$kode] = [
                'id_atribut' => $attr->id,
                'nilai_mentah' => (float) $rawVal,
                'skor' => $skor,
            ];
        }

        if (!isset($nilaiValidSiap['TINGGI'])) {
            return back()->withInput()->withErrors(['atribut.TINGGI' => 'Tinggi badan wajib diisi.']);
        }
        if (count($nilaiValidSiap) < 4) {
            return back()->withInput()->withErrors(['atribut' => 'Minimal 4 atribut tes harus diisi agar sistem pakar dapat melakukan inferensi posisi.']);
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            try {
                $fotoPath = FotoService::prosesDanSimpanFoto($request->file('foto'));
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
            }
        }

        $idPemain = DB::transaction(function () use ($validated, $fotoPath, $nilaiValidSiap) {
            $id = DB::table('pemain')->insertGetId([
                'nama' => trim($validated['nama']),
                'kaki_dominan' => $validated['kaki_dominan'] ?? null,
                'foto_path' => $fotoPath,
                'posisi_asli_id' => $validated['posisi_asli_id'] ?? null,
                'is_dummy' => false,
                'persetujuan_data' => true,
                'dibuat_pada' => now(),
            ]);

            $today = now()->toDateString();
            $rows = [];
            foreach ($nilaiValidSiap as $item) {
                $rows[] = [
                    'id_pemain' => $id,
                    'id_atribut' => $item['id_atribut'],
                    'nilai_mentah' => $item['nilai_mentah'],
                    'skor' => $item['skor'],
                    'tanggal_tes' => $today,
                    'dibuat_pada' => now(),
                ];
            }
            DB::table('hasil_atribut')->insert($rows);

            return $id;
        });

        return redirect()->route('pemain.show', $idPemain)->with('success', 'Data pemain dan hasil tes berhasil disimpan.');
    }

    public function show(int $id)
    {
        $pemain = DB::table('pemain as p')
            ->leftJoin('posisi as pos', 'pos.id', '=', 'p.posisi_asli_id')
            ->where('p.id', $id)
            ->select('p.*', 'pos.nama as posisi_asli_nama', 'pos.kode as posisi_asli_kode')
            ->first();

        if (!$pemain) {
            abort(404, 'Pemain tidak ditemukan.');
        }

        $atributList = DB::table('atribut')->orderBy('urutan')->get();
        $skorPemain = PrediksiHelperService::ambilSkorTerkiniPemain($id);

        $nilaiMentahRows = DB::table('hasil_atribut as h')
            ->join('atribut as a', 'a.id', '=', 'h.id_atribut')
            ->where('h.id_pemain', $id)
            ->orderByDesc('h.tanggal_tes')
            ->orderByDesc('h.id')
            ->select('a.kode', 'a.nama', 'a.satuan', 'h.nilai_mentah', 'h.skor', 'h.tanggal_tes')
            ->get();

        $nilaiTerkini = [];
        foreach ($nilaiMentahRows as $row) {
            if (!isset($nilaiTerkini[$row->kode])) {
                $nilaiTerkini[$row->kode] = $row;
            }
        }

        $prediksi = null;
        $errorPrediksi = null;
        if (count($skorPemain) >= 4) {
            $prediksi = PrediksiHelperService::hitungPrediksiLengkap($skorPemain, $pemain, 'resmi');
        } else {
            $errorPrediksi = 'Minimal 4 atribut terisi untuk melakukan inferensi posisi.';
        }

        return view('pages.pemain.show', compact('pemain', 'atributList', 'skorPemain', 'nilaiTerkini', 'prediksi', 'errorPrediksi'));
    }

    public function updateHasil(Request $request, int $id)
    {
        $pemain = DB::table('pemain')->where('id', $id)->first();
        if (!$pemain) {
            abort(404, 'Pemain tidak ditemukan.');
        }

        $atributDb = DB::table('atribut')->get()->keyBy('kode');
        $inputAtribut = $request->input('atribut', []);
        $today = now()->toDateString();

        $rows = [];
        foreach ($inputAtribut as $kode => $rawVal) {
            if ($rawVal === null || $rawVal === '' || !isset($atributDb[$kode])) {
                continue;
            }
            $attr = $atributDb[$kode];
            try {
                $skor = KonversiService::konversiNilaiKeSkor(
                    (float) $rawVal,
                    (float) $attr->nilai_skor_1,
                    (float) $attr->nilai_skor_99,
                    (float) $attr->nilai_valid_min,
                    (float) $attr->nilai_valid_maks
                );
            } catch (InvalidArgumentException $e) {
                return back()->withErrors(["atribut.{$kode}" => "{$attr->nama}: {$e->getMessage()}"]);
            }
            $rows[] = [
                'id_pemain' => $id,
                'id_atribut' => $attr->id,
                'nilai_mentah' => (float) $rawVal,
                'skor' => $skor,
                'tanggal_tes' => $today,
                'dibuat_pada' => now(),
            ];
        }

        if (empty($rows)) {
            return back()->withErrors(['atribut' => 'Tidak ada nilai tes valid yang dikirimkan.']);
        }

        DB::table('hasil_atribut')->insert($rows);

        return redirect()->route('pemain.show', $id)->with('success', 'Nilai tes terbaru berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $pemain = DB::table('pemain')->where('id', $id)->first();
        if (!$pemain) {
            abort(404);
        }

        FotoService::hapusFileFoto($pemain->foto_path);
        DB::table('pemain')->where('id', $id)->delete();

        return redirect()->route('pemain.index')->with('success', "Pemain {$pemain->nama} berhasil dihapus.");
    }
}
