<?php

namespace App\Http\Controllers;

use App\Services\FotoService;
use App\Services\KonversiService;
use App\Services\PrediksiHelperService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class ApiController extends Controller
{
    public function health()
    {
        $dbOk = true;
        try {
            DB::select('SELECT 1');
        } catch (\Throwable $e) {
            $dbOk = false;
        }

        return response()->json(['status' => 'ok', 'db' => $dbOk]);
    }

    public function atribut()
    {
        return response()->json(DB::table('atribut')->orderBy('urutan')->get());
    }

    public function posisi()
    {
        return response()->json(DB::table('posisi')->orderBy('id')->get());
    }

    public function formasi()
    {
        $formasi = DB::table('formasi')->orderBy('id')->get();
        $slots = DB::table('formasi_slot as fs')
            ->join('posisi as p', 'p.id', '=', 'fs.id_posisi')
            ->orderBy('fs.urutan')
            ->select('fs.*', 'p.kode as kode_posisi', 'p.nama as nama_posisi')
            ->get()
            ->groupBy('id_formasi');

        return response()->json($formasi->map(function ($f) use ($slots) {
            return [
                'id' => $f->id,
                'nama' => $f->nama,
                'slots' => $slots->get($f->id, collect())->values(),
            ];
        }));
    }

    public function listPemain(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $dummy = $request->query('dummy');
        $idTim = $request->query('id_tim');
        $posisiId = $request->query('posisi_id');
        $size = min(2000, max(1, (int) $request->query('size', 20)));

        $query = DB::table('pemain as p')
            ->leftJoin('posisi as pos', 'pos.id', '=', 'p.posisi_asli_id')
            ->select('p.*', 'pos.kode as posisi_asli_kode', 'pos.nama as posisi_asli_nama');

        if ($q !== '') {
            $query->where('p.nama', 'like', "%{$q}%");
        }
        if ($dummy !== null) {
            $query->where('p.is_dummy', filter_var($dummy, FILTER_VALIDATE_BOOLEAN));
        } else {
            $query->where('p.is_dummy', false);
        }
        if ($idTim !== null) {
            $query->where('p.id_tim', (int) $idTim);
        }
        if ($posisiId !== null) {
            $query->where('p.posisi_asli_id', (int) $posisiId);
        }

        $total = $query->count();
        $items = $query->orderByDesc('p.id')->paginate($size);

        return response()->json($items->items(), 200, ['X-Total-Count' => (string) $total]);
    }

    public function showPemain(int $id)
    {
        $pemain = DB::table('pemain as p')
            ->leftJoin('posisi as pos', 'pos.id', '=', 'p.posisi_asli_id')
            ->where('p.id', $id)
            ->select('p.*', 'pos.kode as posisi_asli_kode', 'pos.nama as posisi_asli_nama')
            ->first();

        if (!$pemain) {
            return response()->json(['detail' => 'Pemain tidak ditemukan.'], 404);
        }

        $skor = PrediksiHelperService::ambilSkorTerkiniPemain($id);
        $prediksi = count($skor) >= 4 ? PrediksiHelperService::hitungPrediksiLengkap($skor, $pemain, 'resmi') : null;

        return response()->json([
            'pemain' => $pemain,
            'skor_terkini' => $skor,
            'prediksi' => $prediksi,
        ]);
    }

    public function storePemain(Request $request)
    {
        $v = $request->validate([
            'nama' => 'required|string|min:2|max:100',
            'kaki_dominan' => 'nullable|in:kiri,kanan,keduanya',
            'posisi_asli_id' => 'nullable|integer|exists:posisi,id',
            'persetujuan_data' => 'required|boolean',
        ]);
        if (!$v['persetujuan_data']) {
            return response()->json(['detail' => 'Persetujuan pemrosesan data pribadi wajib disetujui.'], 422);
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            try {
                $fotoPath = FotoService::prosesDanSimpanFoto($request->file('foto'));
            } catch (InvalidArgumentException $e) {
                return response()->json(['detail' => $e->getMessage()], 422);
            }
        }

        $id = DB::table('pemain')->insertGetId([
            'nama' => trim($v['nama']),
            'kaki_dominan' => $v['kaki_dominan'] ?? null,
            'foto_path' => $fotoPath,
            'posisi_asli_id' => $v['posisi_asli_id'] ?? null,
            'is_dummy' => false,
            'persetujuan_data' => true,
            'dibuat_pada' => now(),
        ]);

        return $this->showPemain($id)->setStatusCode(201);
    }

    public function updateHasilPemain(Request $request, int $id)
    {
        $pemain = DB::table('pemain')->where('id', $id)->first();
        if (!$pemain) {
            return response()->json(['detail' => 'Pemain tidak ditemukan.'], 404);
        }

        $hasilInput = $request->input('hasil', $request->all());
        $atributDb = DB::table('atribut')->get()->keyBy('kode');
        $today = now()->toDateString();
        $rows = [];

        foreach ($hasilInput as $kode => $rawVal) {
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
                return response()->json(['detail' => "{$attr->nama}: {$e->getMessage()}"], 422);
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
            return response()->json(['detail' => 'Tidak ada atribut tes valid yang dikirimkan.'], 422);
        }

        DB::table('hasil_atribut')->insert($rows);

        return $this->showPemain($id);
    }

    public function deletePemain(int $id)
    {
        $pemain = DB::table('pemain')->where('id', $id)->first();
        if (!$pemain) {
            return response()->json(['detail' => 'Pemain tidak ditemukan.'], 404);
        }
        FotoService::hapusFileFoto($pemain->foto_path);
        DB::table('pemain')->where('id', $id)->delete();

        return response()->json(['message' => 'Pemain berhasil dihapus.']);
    }

    public function bandingkan(Request $request)
    {
        $rawIds = $request->query('ids', []);
        if (is_string($rawIds)) {
            $rawIds = explode(',', $rawIds);
        }
        $ids = array_slice(array_values(array_unique(array_filter(array_map('intval', (array) $rawIds)))), 0, 3);

        $res = [];
        foreach ($ids as $pid) {
            $pemain = DB::table('pemain')->where('id', $pid)->first();
            if (!$pemain) {
                continue;
            }
            $skor = PrediksiHelperService::ambilSkorTerkiniPemain($pid);
            $pred = count($skor) >= 4 ? PrediksiHelperService::hitungPrediksiLengkap($skor, $pemain, 'resmi') : null;
            $res[] = [
                'id' => $pid,
                'nama' => $pemain->nama,
                'skor' => $skor,
                'prediksi' => $pred,
            ];
        }

        return response()->json($res);
    }

    public function pengujianAkurasi(Request $request)
    {
        $sumber = (string) $request->query('sumber', 'benchmark');
        $data = PengujianController::hitungAkurasi($sumber);

        return response()->json($data);
    }

    public function authLogin(Request $request)
    {
        $v = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = DB::table('admin_user')->where('username', $v['username'])->first();
        if (!$admin || !Hash::check($v['password'], $admin->password_hash)) {
            return response()->json(['detail' => 'Username atau password salah.'], 401);
        }

        $request->session()->regenerate();
        $request->session()->put('admin_user_id', $admin->id);
        $request->session()->put('admin_username', $admin->username);

        return response()->json(['status' => 'ok', 'username' => $admin->username]);
    }

    public function authLogout(Request $request)
    {
        $request->session()->forget(['admin_user_id', 'admin_username']);

        return response()->json(['status' => 'ok']);
    }

    public function authMe(Request $request)
    {
        if (!$request->session()->has('admin_user_id')) {
            return response()->json(['detail' => 'Unauthorized'], 401);
        }

        return response()->json([
            'id' => $request->session()->get('admin_user_id'),
            'username' => $request->session()->get('admin_username'),
        ]);
    }
}
