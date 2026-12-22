<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $jumlahAtribut = DB::table('atribut')->count();
        $jumlahAturan = DB::table('aturan_cf')->where('aktif', true)->count();
        $jumlahPosisi = DB::table('posisi')->count();
        $jumlahPemain = DB::table('pemain')->where('is_dummy', false)->count();

        return view('pages.home', compact('jumlahAtribut', 'jumlahAturan', 'jumlahPosisi', 'jumlahPemain'));
    }

    public function tutorial()
    {
        $atribut = DB::table('atribut')->orderBy('urutan')->get();
        $aturan = DB::table('aturan_cf as r')
            ->join('posisi as p', 'p.id', '=', 'r.id_posisi')
            ->join('atribut as a', 'a.id', '=', 'r.id_atribut')
            ->where('r.aktif', true)
            ->orderBy('p.id')
            ->orderBy('r.id')
            ->select('p.kode as posisi_kode', 'p.nama as posisi_nama', 'a.kode as atribut_kode', 'a.nama as atribut_nama', 'r.cf_pakar', 'r.ambang_skor', 'r.keterangan')
            ->get();

        return view('pages.tutorial', compact('atribut', 'aturan'));
    }

    public function konsultasi()
    {
        $posisi = DB::table('posisi')->orderBy('id')->get();
        $pemain = DB::table('pemain')->orderByDesc('id')->limit(20)->get(['id', 'nama']);

        return view('pages.konsultasi', compact('posisi', 'pemain'));
    }
}
