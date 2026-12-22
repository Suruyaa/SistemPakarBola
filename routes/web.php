<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\BandingkanController;
use App\Http\Controllers\FotmobController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PemainController;
use App\Http\Controllers\PengujianController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\PrediksiApiController;
use App\Http\Controllers\TimController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tutorial', [HomeController::class, 'tutorial'])->name('tutorial');
Route::get('/konsultasi', [HomeController::class, 'konsultasi'])->name('konsultasi');

Route::get('/klub', [FotmobController::class, 'page'])->name('klub.index');
Route::get('/klub/{id}', [FotmobController::class, 'detailPage'])->whereNumber('id')->name('klub.show');

Route::get('/pemain', [PemainController::class, 'index'])->name('pemain.index');
Route::get('/pemain/baru', [PemainController::class, 'create'])->name('pemain.create');
Route::post('/pemain', [PemainController::class, 'store'])->name('pemain.store');
Route::get('/pemain/{id}', [PemainController::class, 'show'])->whereNumber('id')->name('pemain.show');
Route::post('/pemain/{id}/hasil', [PemainController::class, 'updateHasil'])->whereNumber('id')->name('pemain.hasil');
Route::delete('/pemain/{id}', [PemainController::class, 'destroy'])->whereNumber('id')->name('pemain.destroy');

Route::get('/tim', [TimController::class, 'index'])->name('tim.index');

Route::get('/bandingkan', [BandingkanController::class, 'index'])->name('bandingkan');
Route::get('/pengujian', [PengujianController::class, 'index'])->name('pengujian');

Route::get('/impor/template.csv', [AdminController::class, 'unduhTemplateCsv'])->name('impor.template');

Route::prefix('api')->group(function () {
    Route::get('/health', [ApiController::class, 'health'])->name('api.health');
    Route::get('/atribut', [ApiController::class, 'atribut'])->name('api.atribut');
    Route::get('/posisi', [ApiController::class, 'posisi'])->name('api.posisi');
    Route::get('/formasi', [ApiController::class, 'formasi'])->name('api.formasi');

    Route::get('/pemain', [ApiController::class, 'listPemain'])->name('api.pemain.index');
    Route::post('/pemain', [ApiController::class, 'storePemain'])->name('api.pemain.store');
    Route::get('/pemain/{id}', [ApiController::class, 'showPemain'])->whereNumber('id')->name('api.pemain.show');
    Route::put('/pemain/{id}/hasil', [ApiController::class, 'updateHasilPemain'])->whereNumber('id')->name('api.pemain.hasil');
    Route::delete('/pemain/{id}', [ApiController::class, 'deletePemain'])->whereNumber('id')->name('api.pemain.delete');

    Route::post('/predict', [PrediksiApiController::class, 'predict'])->name('api.predict');
    Route::post('/simulasi', [PrediksiApiController::class, 'simulasi'])->name('api.simulasi');
    Route::post('/penjelasan', [PrediksiApiController::class, 'penjelasan'])->name('api.penjelasan');
    Route::post('/konsultasi', [PrediksiApiController::class, 'konsultasi'])->name('api.konsultasi');

    Route::post('/formasi', [TimController::class, 'storeFormasi'])->name('api.formasi.store');
    Route::post('/tim/auto-assign', [TimController::class, 'autoAssign'])->name('api.tim.auto_assign');
    Route::post('/tim', [TimController::class, 'store'])->name('api.tim.store');
    Route::delete('/tim/{id}', [TimController::class, 'destroy'])->whereNumber('id')->name('api.tim.destroy');

    Route::get('/bandingkan', [ApiController::class, 'bandingkan'])->name('api.bandingkan');
    Route::get('/pengujian/akurasi', [ApiController::class, 'pengujianAkurasi'])->name('api.pengujian.akurasi');

    Route::get('/fotmob/leagues', [FotmobController::class, 'leagues'])->name('api.fotmob.leagues');
    Route::get('/fotmob/teams', [FotmobController::class, 'teams'])->name('api.fotmob.teams');
    Route::get('/fotmob/teams/{id}', [FotmobController::class, 'teamDetail'])->whereNumber('id')->name('api.fotmob.teams.detail');
    Route::get('/fotmob/team/{id}', [FotmobController::class, 'teamDetail'])->whereNumber('id');
    Route::post('/fotmob/sync-team/{teamId}', [FotmobController::class, 'syncTeam'])->whereNumber('teamId')->name('api.fotmob.sync');
    Route::post('/fotmob/seed-all', [FotmobController::class, 'seedAll'])->name('api.fotmob.seed_all');
    Route::delete('/fotmob/clear-dummy', [FotmobController::class, 'clearDummy'])->name('api.fotmob.clear_dummy');
    Route::get('/fotmob/image', [FotmobController::class, 'proxyImage'])->name('api.fotmob.image');

    Route::post('/pengunjung/ping', [PengunjungController::class, 'ping'])->name('api.pengunjung.ping');
    Route::get('/pengunjung/stats', [PengunjungController::class, 'stats'])->name('api.pengunjung.stats');
    Route::get('/pengunjung/online-count', [PengunjungController::class, 'onlineCount'])->name('api.pengunjung.online_count');
    Route::get('/pengunjung/live-guests', [PengunjungController::class, 'liveGuests'])->name('api.pengunjung.live_guests');

    Route::post('/auth/login', [ApiController::class, 'authLogin'])->name('api.auth.login');
    Route::post('/auth/logout', [ApiController::class, 'authLogout'])->name('api.auth.logout');
    Route::get('/auth/me', [ApiController::class, 'authMe'])->name('api.auth.me');
});

Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::middleware('admin.auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/aturan', [AdminController::class, 'storeAturan'])->name('aturan.store');
    Route::put('/aturan/{id}', [AdminController::class, 'updateAturan'])->name('aturan.update');
    Route::delete('/aturan/{id}', [AdminController::class, 'deleteAturan'])->name('aturan.delete');
    Route::put('/atribut/{id}', [AdminController::class, 'updateAtribut'])->name('atribut.update');
    Route::put('/bobot-ovr', [AdminController::class, 'updateBobotOvr'])->name('bobot_ovr.update');
    Route::post('/dummy/muat', [AdminController::class, 'muatDummy'])->name('dummy.muat');
    Route::delete('/dummy', [AdminController::class, 'hapusDummy'])->name('dummy.hapus');
    Route::post('/impor', [AdminController::class, 'imporCsv'])->name('impor');
    Route::get('/ekspor', [AdminController::class, 'eksporJson'])->name('ekspor');
});
