<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posisi', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('kode', 30)->unique();
            $table->string('nama', 50);
            $table->text('deskripsi')->nullable();
        });

        Schema::create('stat', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('kode', 5)->unique();
            $table->string('nama', 50);
            $table->boolean('untuk_kiper')->default(false);
            $table->tinyInteger('urutan')->default(0);
        });

        Schema::create('atribut', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('kode', 30)->unique();
            $table->string('nama', 80);
            $table->enum('kategori', ['fisik', 'teknik', 'mental', 'kiper']);
            $table->enum('sumber', ['ukur', 'pelatih']);
            $table->string('satuan', 20);
            $table->decimal('nilai_skor_1', 8, 2);
            $table->decimal('nilai_skor_99', 8, 2);
            $table->decimal('nilai_valid_min', 8, 2);
            $table->decimal('nilai_valid_maks', 8, 2);
            $table->boolean('wajib')->default(false);
            $table->boolean('khusus_kiper')->default(false);
            $table->text('petunjuk')->nullable();
            $table->string('sumber_norma', 255)->nullable();
            $table->smallInteger('urutan')->default(0);
        });

        Schema::create('stat_atribut', function (Blueprint $table) {
            $table->unsignedTinyInteger('id_stat');
            $table->unsignedSmallInteger('id_atribut');
            $table->decimal('bobot', 4, 2);

            $table->primary(['id_stat', 'id_atribut']);
            $table->foreign('id_stat')->references('id')->on('stat')->onDelete('cascade');
            $table->foreign('id_atribut')->references('id')->on('atribut')->onDelete('cascade');
        });

        Schema::create('aturan_cf', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedTinyInteger('id_posisi');
            $table->unsignedSmallInteger('id_atribut');
            $table->decimal('cf_pakar', 3, 2);
            $table->unsignedTinyInteger('ambang_skor')->default(60);
            $table->string('keterangan', 255)->nullable();
            $table->boolean('aktif')->default(true);

            $table->unique(['id_posisi', 'id_atribut'], 'uq_posisi_atribut');
            $table->foreign('id_posisi')->references('id')->on('posisi')->onDelete('cascade');
            $table->foreign('id_atribut')->references('id')->on('atribut')->onDelete('cascade');
        });

        Schema::create('bobot_ovr', function (Blueprint $table) {
            $table->unsignedTinyInteger('id_posisi');
            $table->unsignedTinyInteger('id_stat');
            $table->decimal('bobot', 4, 2);

            $table->primary(['id_posisi', 'id_stat']);
            $table->foreign('id_posisi')->references('id')->on('posisi')->onDelete('cascade');
            $table->foreign('id_stat')->references('id')->on('stat')->onDelete('cascade');
        });

        Schema::create('formasi', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('nama', 100)->unique();
        });

        Schema::create('formasi_slot', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->unsignedTinyInteger('id_formasi');
            $table->string('kode_slot', 10);
            $table->unsignedTinyInteger('id_posisi');
            $table->unsignedTinyInteger('x');
            $table->unsignedTinyInteger('y');
            $table->tinyInteger('urutan')->default(0);

            $table->unique(['id_formasi', 'kode_slot'], 'uq_formasi_slot');
            $table->foreign('id_formasi')->references('id')->on('formasi')->onDelete('cascade');
            $table->foreign('id_posisi')->references('id')->on('posisi');
        });

        Schema::create('liga', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('nama', 100);
            $table->string('negara', 60);
            $table->string('logo_url', 255)->nullable();
            $table->unsignedInteger('fotmob_id')->nullable()->index('idx_fotmob_liga');
        });

        Schema::create('tim', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->unsignedTinyInteger('id_formasi');
            $table->unsignedSmallInteger('id_liga')->nullable();
            $table->string('logo_url', 255)->nullable();
            $table->unsignedInteger('fotmob_id')->nullable()->index('idx_fotmob_tim');
            $table->smallInteger('rating_ovr')->nullable();
            $table->smallInteger('rating_att')->nullable();
            $table->smallInteger('rating_mid')->nullable();
            $table->smallInteger('rating_def')->nullable();
            $table->boolean('is_piala_presiden')->default(false);
            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('id_formasi')->references('id')->on('formasi');
            $table->foreign('id_liga')->references('id')->on('liga')->onDelete('set null');
        });

        Schema::create('pemain', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->enum('kaki_dominan', ['kiri', 'kanan', 'keduanya'])->nullable();
            $table->string('foto_path', 255)->nullable();
            $table->unsignedTinyInteger('posisi_asli_id')->nullable();
            $table->unsignedBigInteger('id_tim')->nullable();
            $table->unsignedInteger('fotmob_id')->nullable()->index('idx_fotmob_pemain');
            $table->smallInteger('nomor_punggung')->nullable();
            $table->smallInteger('usia')->nullable();
            $table->string('negara', 60)->nullable();
            $table->boolean('is_dummy')->default(false)->index('idx_dummy');
            $table->boolean('persetujuan_data')->default(false);
            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('posisi_asli_id')->references('id')->on('posisi')->onDelete('set null');
        });

        Schema::create('hasil_atribut', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pemain');
            $table->unsignedSmallInteger('id_atribut');
            $table->decimal('nilai_mentah', 8, 2);
            $table->unsignedTinyInteger('skor');
            $table->date('tanggal_tes');
            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('id_pemain')->references('id')->on('pemain')->onDelete('cascade');
            $table->foreign('id_atribut')->references('id')->on('atribut')->onDelete('cascade');
            $table->index(['id_pemain', 'id_atribut', 'tanggal_tes'], 'idx_pemain_atribut');
        });

        Schema::create('riwayat_prediksi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pemain')->nullable();
            $table->enum('mode', ['resmi', 'simulasi'])->default('resmi');
            $table->json('input_json');
            $table->json('hasil_json');
            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('id_pemain')->references('id')->on('pemain')->onDelete('cascade');
        });

        Schema::create('cache_penjelasan', function (Blueprint $table) {
            $table->char('hash', 64)->primary();
            $table->json('isi_json');
            $table->timestamp('dibuat_pada')->useCurrent();
        });

        Schema::create('tim_pemain', function (Blueprint $table) {
            $table->unsignedBigInteger('id_tim');
            $table->unsignedSmallInteger('id_slot');
            $table->unsignedBigInteger('id_pemain');

            $table->primary(['id_tim', 'id_slot']);
            $table->unique(['id_tim', 'id_pemain'], 'uq_tim_pemain');
            $table->foreign('id_tim')->references('id')->on('tim')->onDelete('cascade');
            $table->foreign('id_slot')->references('id')->on('formasi_slot');
            $table->foreign('id_pemain')->references('id')->on('pemain')->onDelete('cascade');
        });

        Schema::create('admin_user', function (Blueprint $table) {
            $table->increments('id');
            $table->string('username', 50)->unique();
            $table->string('password_hash', 255);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_user');
        Schema::dropIfExists('tim_pemain');
        Schema::dropIfExists('cache_penjelasan');
        Schema::dropIfExists('riwayat_prediksi');
        Schema::dropIfExists('hasil_atribut');
        Schema::dropIfExists('pemain');
        Schema::dropIfExists('tim');
        Schema::dropIfExists('liga');
        Schema::dropIfExists('formasi_slot');
        Schema::dropIfExists('formasi');
        Schema::dropIfExists('bobot_ovr');
        Schema::dropIfExists('aturan_cf');
        Schema::dropIfExists('stat_atribut');
        Schema::dropIfExists('atribut');
        Schema::dropIfExists('stat');
        Schema::dropIfExists('posisi');
    }
};
