<?php

namespace App\Http\Controllers;

use App\Services\FotoService;
use App\Services\KonversiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class AdminController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->has('admin_user_id')) {
            return redirect()->route('admin.index');
        }

        return view('pages.admin.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = DB::table('admin_user')->where('username', $validated['username'])->first();
        if (!$admin || !Hash::check($validated['password'], $admin->password_hash)) {
            return back()->withErrors(['login' => 'Username atau password salah.'])->withInput();
        }

        $request->session()->regenerate();
        $request->session()->put('admin_user_id', $admin->id);
        $request->session()->put('admin_username', $admin->username);

        return redirect()->route('admin.index')->with('success', 'Berhasil masuk sebagai admin.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_user_id', 'admin_username']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function index()
    {
        $posisi = DB::table('posisi')->orderBy('id')->get();
        $atribut = DB::table('atribut')->orderBy('urutan')->get();
        $stat = DB::table('stat')->orderBy('untuk_kiper')->orderBy('urutan')->get();

        $aturan = DB::table('aturan_cf as r')
            ->join('posisi as p', 'p.id', '=', 'r.id_posisi')
            ->join('atribut as a', 'a.id', '=', 'r.id_atribut')
            ->orderBy('p.id')
            ->orderBy('r.id')
            ->select('r.*', 'p.kode as posisi_kode', 'p.nama as posisi_nama', 'a.kode as atribut_kode', 'a.nama as atribut_nama')
            ->get();

        $bobotOvr = DB::table('bobot_ovr as bo')
            ->join('posisi as p', 'p.id', '=', 'bo.id_posisi')
            ->join('stat as s', 's.id', '=', 'bo.id_stat')
            ->orderBy('p.id')
            ->orderBy('s.urutan')
            ->select('bo.*', 'p.kode as posisi_kode', 'p.nama as posisi_nama', 's.kode as stat_kode', 's.nama as stat_nama')
            ->get();

        $jumlahDummy = DB::table('pemain')->where('is_dummy', true)->count();
        $jumlahAsli = DB::table('pemain')->where('is_dummy', false)->count();

        return view('pages.admin.index', compact('posisi', 'atribut', 'stat', 'aturan', 'bobotOvr', 'jumlahDummy', 'jumlahAsli'));
    }

    public function storeAturan(Request $request)
    {
        $v = $request->validate([
            'id_posisi' => 'required|integer|exists:posisi,id',
            'id_atribut' => 'required|integer|exists:atribut,id',
            'cf_pakar' => 'required|numeric|min:0.01|max:1.00',
            'ambang_skor' => 'required|integer|min:1|max:99',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $exists = DB::table('aturan_cf')
            ->where('id_posisi', $v['id_posisi'])
            ->where('id_atribut', $v['id_atribut'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['aturan' => 'Aturan untuk kombinasi posisi dan atribut tersebut sudah ada.']);
        }

        DB::table('aturan_cf')->insert([
            'id_posisi' => $v['id_posisi'],
            'id_atribut' => $v['id_atribut'],
            'cf_pakar' => $v['cf_pakar'],
            'ambang_skor' => $v['ambang_skor'],
            'keterangan' => $v['keterangan'] ?? null,
            'aktif' => true,
        ]);

        return back()->with('success', 'Aturan CF baru berhasil ditambahkan.');
    }

    public function updateAturan(Request $request, int $id)
    {
        $v = $request->validate([
            'cf_pakar' => 'required|numeric|min:0.01|max:1.00',
            'ambang_skor' => 'required|integer|min:1|max:99',
            'keterangan' => 'nullable|string|max:255',
            'aktif' => 'nullable|boolean',
        ]);

        $updateData = [
            'cf_pakar' => $v['cf_pakar'],
            'ambang_skor' => $v['ambang_skor'],
            'aktif' => $request->has('aktif') ? (bool) $request->input('aktif') : false,
        ];
        if ($request->has('keterangan')) {
            $updateData['keterangan'] = $v['keterangan'] ?? null;
        }

        DB::table('aturan_cf')->where('id', $id)->update($updateData);

        return back()->with('success', 'Aturan CF berhasil diperbarui.');
    }

    public function deleteAturan(int $id)
    {
        DB::table('aturan_cf')->where('id', $id)->delete();

        return back()->with('success', 'Aturan CF berhasil dihapus.');
    }

    public function updateAtribut(Request $request, int $id)
    {
        $v = $request->validate([
            'nama' => 'required|string|max:80',
            'satuan' => 'required|string|max:20',
            'nilai_skor_1' => 'required|numeric',
            'nilai_skor_99' => 'required|numeric',
            'nilai_valid_min' => 'required|numeric',
            'nilai_valid_maks' => 'required|numeric',
            'sumber_norma' => 'nullable|string|max:255',
        ]);

        if ((float) $v['nilai_skor_1'] === (float) $v['nilai_skor_99']) {
            return back()->withErrors(['atribut' => 'nilai_skor_1 dan nilai_skor_99 tidak boleh sama.']);
        }
        if ((float) $v['nilai_valid_min'] >= (float) $v['nilai_valid_maks']) {
            return back()->withErrors(['atribut' => 'nilai_valid_min harus lebih kecil dari nilai_valid_maks.']);
        }

        DB::table('atribut')->where('id', $id)->update($v);

        return back()->with('success', "Norma atribut {$v['nama']} berhasil diperbarui.");
    }

    public function updateBobotOvr(Request $request)
    {
        $v = $request->validate([
            'id_posisi' => 'required|integer|exists:posisi,id',
            'id_stat' => 'required|integer|exists:stat,id',
            'bobot' => 'required|numeric|min:0|max:1',
        ]);

        DB::table('bobot_ovr')
            ->where('id_posisi', $v['id_posisi'])
            ->where('id_stat', $v['id_stat'])
            ->update(['bobot' => $v['bobot']]);

        return back()->with('success', 'Bobot OVR berhasil diperbarui.');
    }

    public function muatDummy()
    {
        PengujianController::autoSeedDummyJikaKosong();

        return back()->with('success', 'Dataset dummy benchmark berhasil dimuat.');
    }

    public function hapusDummy()
    {
        $dummy = DB::table('pemain')->where('is_dummy', true)->get(['id', 'foto_path']);
        foreach ($dummy as $d) {
            FotoService::hapusFileFoto($d->foto_path);
        }
        DB::table('pemain')->where('is_dummy', true)->delete();

        return back()->with('success', 'Semua data dummy berhasil dihapus tanpa menyentuh data asli.');
    }

    public function unduhTemplateCsv()
    {
        $headers = [
            'nama', 'kaki_dominan', 'posisi_asli',
            'TINGGI', 'KECEPATAN', 'AKSELERASI', 'STAMINA', 'LOMPAT',
            'DRIBBLING', 'PASSING', 'SHOOTING', 'DUEL_FISIK', 'TACKLING',
            'MARKING', 'HEADING', 'VISI', 'POSITIONING', 'REFLEKS', 'TANGKAPAN', 'DISTRIBUSI',
        ];
        $rows = [
            $headers,
            ['Contoh Striker', 'kanan', 'STRIKER', '182', '4.1', '1.7', '2800', '65', '9.2', '7', '9', '8', '4', '4', '7', '7', '', '', '', ''],
            ['Contoh Kiper', 'kanan', 'KIPER', '188', '4.8', '2.1', '2400', '60', '13.0', '5', '3', '7', '3', '3', '6', '6', '8', '220', '9', '45'],
        ];

        $handle = fopen('php://temp', 'r+');
        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_pemain.csv"',
        ]);
    }

    public function imporCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');
        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return back()->withErrors(['impor' => 'File CSV kosong atau tidak valid.']);
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $atributDb = DB::table('atribut')->get()->keyBy('kode');
        $posisiDb = DB::table('posisi')->pluck('id', 'kode')->toArray();
        $today = now()->toDateString();

        $berhasil = 0;
        $gagal = 0;
        $errors = [];
        $lineNum = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $lineNum++;
            if (count($row) !== count($header)) {
                $gagal++;
                $errors[] = "Baris {$lineNum}: Jumlah kolom tidak sesuai.";
                continue;
            }
            $assoc = array_combine($header, $row);
            $nama = trim($assoc['nama'] ?? '');
            if (mb_strlen($nama) < 2) {
                $gagal++;
                $errors[] = "Baris {$lineNum}: Nama minimal 2 karakter.";
                continue;
            }

            $kaki = strtolower(trim($assoc['kaki_dominan'] ?? ''));
            if (!in_array($kaki, ['kiri', 'kanan', 'keduanya'], true)) {
                $kaki = null;
            }
            $posKode = strtoupper(trim($assoc['posisi_asli'] ?? ''));
            $posId = $posisiDb[$posKode] ?? null;

            try {
                DB::transaction(function () use ($assoc, $nama, $kaki, $posId, $atributDb, $today) {
                    $idPemain = DB::table('pemain')->insertGetId([
                        'nama' => $nama,
                        'kaki_dominan' => $kaki,
                        'posisi_asli_id' => $posId,
                        'is_dummy' => false,
                        'persetujuan_data' => true,
                        'dibuat_pada' => now(),
                    ]);

                    $hasilRows = [];
                    foreach ($atributDb as $kode => $attr) {
                        $val = trim($assoc[$kode] ?? '');
                        if ($val === '') {
                            continue;
                        }
                        $skor = KonversiService::konversiNilaiKeSkor(
                            (float) $val,
                            (float) $attr->nilai_skor_1,
                            (float) $attr->nilai_skor_99,
                            (float) $attr->nilai_valid_min,
                            (float) $attr->nilai_valid_maks
                        );
                        $hasilRows[] = [
                            'id_pemain' => $idPemain,
                            'id_atribut' => $attr->id,
                            'nilai_mentah' => (float) $val,
                            'skor' => $skor,
                            'tanggal_tes' => $today,
                            'dibuat_pada' => now(),
                        ];
                    }
                    if (!empty($hasilRows)) {
                        DB::table('hasil_atribut')->insert($hasilRows);
                    }
                });
                $berhasil++;
            } catch (InvalidArgumentException|\Throwable $e) {
                $gagal++;
                $errors[] = "Baris {$lineNum} ({$nama}): " . $e->getMessage();
            }
        }
        fclose($handle);

        $msg = "Impor selesai: {$berhasil} berhasil, {$gagal} gagal.";
        if (!empty($errors)) {
            return back()->with('success', $msg)->withErrors(['impor_detail' => implode(' | ', array_slice($errors, 0, 5))]);
        }

        return back()->with('success', $msg);
    }

    public function eksporJson()
    {
        $pemain = DB::table('pemain')->orderBy('id')->get();
        $hasil = DB::table('hasil_atribut as h')
            ->join('atribut as a', 'a.id', '=', 'h.id_atribut')
            ->select('h.id_pemain', 'a.kode', 'h.nilai_mentah', 'h.skor', 'h.tanggal_tes')
            ->get()
            ->groupBy('id_pemain');

        $payload = $pemain->map(function ($p) use ($hasil) {
            return [
                'id' => $p->id,
                'nama' => $p->nama,
                'kaki_dominan' => $p->kaki_dominan,
                'is_dummy' => (bool) $p->is_dummy,
                'hasil' => $hasil->get($p->id, collect())->values(),
            ];
        });

        return response()->json($payload, 200, [
            'Content-Disposition' => 'attachment; filename="ekspor_pemain.json"',
        ]);
    }
}
