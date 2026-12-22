<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KnowledgeBaseSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('posisi')->count() > 0) {
            return;
        }

        DB::table('posisi')->insert([
            ['kode' => 'KIPER', 'nama' => 'Kiper', 'deskripsi' => 'Penjaga gawang utama yang bertanggung jawab mencegah gol lawan.'],
            ['kode' => 'BEK_TENGAH', 'nama' => 'Bek Tengah', 'deskripsi' => 'Pemain bertahan poros tengah yang menjaga area penalti dan duel udara.'],
            ['kode' => 'BEK_SAYAP', 'nama' => 'Bek Sayap', 'deskripsi' => 'Pemain bertahan sisi lapangan yang aktif bertahan dan menyisir serangan sayap.'],
            ['kode' => 'GELANDANG_BERTAHAN', 'nama' => 'Gelandang Bertahan', 'deskripsi' => 'Gelandang jangkar pemutus aliran serangan lawan dan pengatur transisi.'],
            ['kode' => 'GELANDANG_SERANG', 'nama' => 'Gelandang Serang', 'deskripsi' => 'Kreator serangan di lini tengah, pengumpan kunci, dan ancaman dari lini kedua.'],
            ['kode' => 'WINGER', 'nama' => 'Winger', 'deskripsi' => 'Penyerang sayap lincah yang mengandalkan kecepatan, dribble, dan umpan silang.'],
            ['kode' => 'STRIKER', 'nama' => 'Striker', 'deskripsi' => 'Penyerang tengah utama pencetak gol dan target man di kotak penalti.'],
        ]);

        DB::table('stat')->insert([
            ['kode' => 'PAC', 'nama' => 'Pace', 'untuk_kiper' => false, 'urutan' => 1],
            ['kode' => 'SHO', 'nama' => 'Shooting', 'untuk_kiper' => false, 'urutan' => 2],
            ['kode' => 'PAS', 'nama' => 'Passing', 'untuk_kiper' => false, 'urutan' => 3],
            ['kode' => 'DRI', 'nama' => 'Dribbling', 'untuk_kiper' => false, 'urutan' => 4],
            ['kode' => 'DEF', 'nama' => 'Defending', 'untuk_kiper' => false, 'urutan' => 5],
            ['kode' => 'PHY', 'nama' => 'Physical', 'untuk_kiper' => false, 'urutan' => 6],
            ['kode' => 'DIV', 'nama' => 'Diving', 'untuk_kiper' => true, 'urutan' => 1],
            ['kode' => 'HAN', 'nama' => 'Handling', 'untuk_kiper' => true, 'urutan' => 2],
            ['kode' => 'KIC', 'nama' => 'Kicking', 'untuk_kiper' => true, 'urutan' => 3],
            ['kode' => 'REF', 'nama' => 'Reflexes', 'untuk_kiper' => true, 'urutan' => 4],
            ['kode' => 'SPD', 'nama' => 'Speed', 'untuk_kiper' => true, 'urutan' => 5],
            ['kode' => 'POS', 'nama' => 'Positioning', 'untuk_kiper' => true, 'urutan' => 6],
        ]);

        DB::table('atribut')->insert([
            ['kode' => 'TINGGI', 'nama' => 'Tinggi badan', 'kategori' => 'fisik', 'sumber' => 'ukur', 'satuan' => 'cm', 'nilai_skor_1' => 160.00, 'nilai_skor_99' => 195.00, 'nilai_valid_min' => 140.00, 'nilai_valid_maks' => 220.00, 'wajib' => true, 'khusus_kiper' => false, 'petunjuk' => 'Ukur tinggi badan berdiri tegak tanpa alas kaki dalam sentimeter.', 'sumber_norma' => 'Acuan: Chamari et al. (2004, DOI:10.1136/bjsm.2002.004374); Goto (2012, Loughborough); Rebelo et al. (2012, DOI:10.1055/s-0032-1323729)', 'urutan' => 1],
            ['kode' => 'KECEPATAN', 'nama' => 'Sprint 30 m', 'kategori' => 'fisik', 'sumber' => 'ukur', 'satuan' => 'detik', 'nilai_skor_1' => 5.50, 'nilai_skor_99' => 3.90, 'nilai_valid_min' => 3.50, 'nilai_valid_maks' => 8.00, 'wajib' => false, 'khusus_kiper' => false, 'petunjuk' => 'Sprint 30 meter dari start diam, catat waktu dalam detik (lebih kecil lebih baik).', 'sumber_norma' => 'Acuan: Goto (2012, U17 4.15±0.11s); Chamari et al. (2004, DOI:10.1136/bjsm.2002.004374); Benchmark Elite 3.80-4.10s', 'urutan' => 2],
            ['kode' => 'AKSELERASI', 'nama' => 'Sprint 10 m', 'kategori' => 'fisik', 'sumber' => 'ukur', 'satuan' => 'detik', 'nilai_skor_1' => 2.30, 'nilai_skor_99' => 1.70, 'nilai_valid_min' => 1.40, 'nilai_valid_maks' => 4.00, 'wajib' => false, 'khusus_kiper' => false, 'petunjuk' => 'Sprint 10 meter dari start diam untuk mengukur akselerasi awal (lebih kecil lebih baik).', 'sumber_norma' => 'Acuan: Towlson (2016, EPPP); Silva et al. (2015, DOI:10.1186/s40798-015-0006-z); Benchmark Elite 1.55-1.70s', 'urutan' => 3],
            ['kode' => 'STAMINA', 'nama' => 'Tes Cooper 12 menit', 'kategori' => 'fisik', 'sumber' => 'ukur', 'satuan' => 'meter', 'nilai_skor_1' => 1800.00, 'nilai_skor_99' => 3400.00, 'nilai_valid_min' => 1000.00, 'nilai_valid_maks' => 4000.00, 'wajib' => false, 'khusus_kiper' => false, 'petunjuk' => 'Jarak total yang ditempuh lari berkelanjutan selama 12 menit dalam meter.', 'sumber_norma' => 'Acuan: Sylejmani et al. (2019, DOI:10.4067/s0717-95022019000401429); Benchmark Cooper Elite 3000-3800m', 'urutan' => 4],
            ['kode' => 'LOMPAT', 'nama' => 'Vertical jump', 'kategori' => 'fisik', 'sumber' => 'ukur', 'satuan' => 'cm', 'nilai_skor_1' => 25.00, 'nilai_skor_99' => 70.00, 'nilai_valid_min' => 10.00, 'nilai_valid_maks' => 100.00, 'wajib' => false, 'khusus_kiper' => false, 'petunjuk' => 'Selisih tinggi raihan tegak dengan lompatan vertikal tanpa awalan (cm).', 'sumber_norma' => 'Acuan: Goto (2012, CMJ 48±6cm); Rebelo et al. (2012, DOI:10.1055/s-0032-1323729); Benchmark Elite 45-60+ cm', 'urutan' => 5],
            ['kode' => 'DRIBBLING', 'nama' => 'Slalom 5 cone', 'kategori' => 'teknik', 'sumber' => 'ukur', 'satuan' => 'detik', 'nilai_skor_1' => 14.00, 'nilai_skor_99' => 8.00, 'nilai_valid_min' => 5.00, 'nilai_valid_maks' => 30.00, 'wajib' => false, 'khusus_kiper' => false, 'petunjuk' => 'Membawa bola zigzag melewati 5 cone berjarak 2 meter bolak-balik (lebih kecil lebih baik).', 'sumber_norma' => 'Acuan protokol slalom: Goto (2012, slalom agility); Sanpasitt et al. (2025, DOI:10.46634/riics.445); seed awal', 'urutan' => 6],
            ['kode' => 'PASSING', 'nama' => '10 operan ke target', 'kategori' => 'teknik', 'sumber' => 'ukur', 'satuan' => 'jumlah', 'nilai_skor_1' => 0.00, 'nilai_skor_99' => 10.00, 'nilai_valid_min' => 0.00, 'nilai_valid_maks' => 10.00, 'wajib' => false, 'khusus_kiper' => false, 'petunjuk' => 'Jumlah operan lambung dan datar tepat sasaran ke target dari 10 percobaan.', 'sumber_norma' => 'Acuan domain teknik: Rebelo-Goncalves (2015, UC Portugal); Sanpasitt et al. (2025); skala 0-10 seed awal', 'urutan' => 7],
            ['kode' => 'SHOOTING', 'nama' => '10 tendangan ke zona', 'kategori' => 'teknik', 'sumber' => 'ukur', 'satuan' => 'jumlah', 'nilai_skor_1' => 0.00, 'nilai_skor_99' => 10.00, 'nilai_valid_min' => 0.00, 'nilai_valid_maks' => 10.00, 'wajib' => false, 'khusus_kiper' => false, 'petunjuk' => 'Jumlah tendangan terarah yang masuk zona target gawang dari 10 percobaan.', 'sumber_norma' => 'Acuan domain teknik: Rebelo-Goncalves (2015, UC Portugal); Abarghoueinejad (2021, DOI:10.34626/pj6d-gr08); skala 0-10 seed awal', 'urutan' => 8],
            ['kode' => 'DUEL_FISIK', 'nama' => 'Duel fisik', 'kategori' => 'fisik', 'sumber' => 'pelatih', 'satuan' => 'skala 1-10', 'nilai_skor_1' => 1.00, 'nilai_skor_99' => 10.00, 'nilai_valid_min' => 1.00, 'nilai_valid_maks' => 10.00, 'wajib' => false, 'khusus_kiper' => false, 'petunjuk' => 'Penilaian pelatih atas ketahanan dan kekuatan memenangkan kontak badan lawan (skala 1-10).', 'sumber_norma' => 'Penilaian pelatih skala 1-10; acuan tuntutan fisik: Silva et al. (2015, DOI:10.1186/s40798-015-0006-z)', 'urutan' => 9],
            ['kode' => 'TACKLING', 'nama' => 'Tackling', 'kategori' => 'teknik', 'sumber' => 'pelatih', 'satuan' => 'skala 1-10', 'nilai_skor_1' => 1.00, 'nilai_skor_99' => 10.00, 'nilai_valid_min' => 1.00, 'nilai_valid_maks' => 10.00, 'wajib' => false, 'khusus_kiper' => false, 'petunjuk' => 'Penilaian pelatih atas teknik merebut bola, standing tackle, dan sliding tackle bersih (skala 1-10).', 'sumber_norma' => 'Penilaian pelatih skala 1-10; acuan kriteria bertahan: Jinteks (DOI:10.51401/jinteks.v7i2.6151)', 'urutan' => 10],
            ['kode' => 'MARKING', 'nama' => 'Marking', 'kategori' => 'teknik', 'sumber' => 'pelatih', 'satuan' => 'skala 1-10', 'nilai_skor_1' => 1.00, 'nilai_skor_99' => 10.00, 'nilai_valid_min' => 1.00, 'nilai_valid_maks' => 10.00, 'wajib' => false, 'khusus_kiper' => false, 'petunjuk' => 'Penilaian pelatih atas kedisiplinan menjaga lawan dan menutup ruang gerak (skala 1-10).', 'sumber_norma' => 'Penilaian pelatih skala 1-10; acuan kriteria bertahan: Jinteks (DOI:10.51401/jinteks.v7i2.6151)', 'urutan' => 11],
            ['kode' => 'HEADING', 'nama' => 'Duel udara/heading', 'kategori' => 'teknik', 'sumber' => 'pelatih', 'satuan' => 'skala 1-10', 'nilai_skor_1' => 1.00, 'nilai_skor_99' => 10.00, 'nilai_valid_min' => 1.00, 'nilai_valid_maks' => 10.00, 'wajib' => false, 'khusus_kiper' => false, 'petunjuk' => 'Penilaian pelatih atas akurasi sundulan bola dan timing duel udara (skala 1-10).', 'sumber_norma' => 'Penilaian pelatih skala 1-10; acuan duel udara bek/striker: Towlson (2016); Jinteks (DOI:10.51401/jinteks.v7i2.6151)', 'urutan' => 12],
            ['kode' => 'VISI', 'nama' => 'Visi bermain', 'kategori' => 'mental', 'sumber' => 'pelatih', 'satuan' => 'skala 1-10', 'nilai_skor_1' => 1.00, 'nilai_skor_99' => 10.00, 'nilai_valid_min' => 1.00, 'nilai_valid_maks' => 10.00, 'wajib' => false, 'khusus_kiper' => false, 'petunjuk' => 'Penilaian pelatih atas pembacaan permainan, pemindaian ruang, dan pengambilan keputusan (skala 1-10).', 'sumber_norma' => 'Penilaian pelatih skala 1-10; acuan aspek mental/taktis: Jinteks (DOI:10.51401/jinteks.v7i2.6151)', 'urutan' => 13],
            ['kode' => 'POSITIONING', 'nama' => 'Positioning kiper', 'kategori' => 'kiper', 'sumber' => 'pelatih', 'satuan' => 'skala 1-10', 'nilai_skor_1' => 1.00, 'nilai_skor_99' => 10.00, 'nilai_valid_min' => 1.00, 'nilai_valid_maks' => 10.00, 'wajib' => false, 'khusus_kiper' => true, 'petunjuk' => 'Penilaian pelatih atas penempatan sudut dan posisi gawang kiper (skala 1-10).', 'sumber_norma' => 'Penilaian pelatih skala 1-10; acuan antisipasi kiper: Savelsbergh et al. (2002, DOI:10.1080/026404102317284826)', 'urutan' => 14],
            ['kode' => 'REFLEKS', 'nama' => 'Waktu reaksi kiper', 'kategori' => 'kiper', 'sumber' => 'ukur', 'satuan' => 'ms', 'nilai_skor_1' => 450.00, 'nilai_skor_99' => 200.00, 'nilai_valid_min' => 150.00, 'nilai_valid_maks' => 800.00, 'wajib' => false, 'khusus_kiper' => true, 'petunjuk' => 'Waktu reaksi visual refleks kiper terhadap tembakan mendadak (lebih kecil lebih baik).', 'sumber_norma' => 'Acuan: Piechota & Majorczyk (2023, DOI:10.3390/s23094483, Senior 250-260ms, Novice 300-320ms); Obetko et al. (2020)', 'urutan' => 15],
            ['kode' => 'TANGKAPAN', 'nama' => '10 tembakan ditangkap', 'kategori' => 'kiper', 'sumber' => 'ukur', 'satuan' => 'jumlah', 'nilai_skor_1' => 0.00, 'nilai_skor_99' => 10.00, 'nilai_valid_min' => 0.00, 'nilai_valid_maks' => 10.00, 'wajib' => false, 'khusus_kiper' => true, 'petunjuk' => 'Jumlah bola tembakan yang berhasil ditangkap bersih dan dikuasai dari 10 percobaan.', 'sumber_norma' => 'Acuan teknik kiper: Rebelo-Goncalves (2015, UC Portugal); GTech (DOI:10.33379/gtech.v8i4.5052); skala 0-10 seed awal', 'urutan' => 16],
            ['kode' => 'DISTRIBUSI', 'nama' => 'Jarak distribusi bola', 'kategori' => 'kiper', 'sumber' => 'ukur', 'satuan' => 'meter', 'nilai_skor_1' => 20.00, 'nilai_skor_99' => 55.00, 'nilai_valid_min' => 10.00, 'nilai_valid_maks' => 80.00, 'wajib' => false, 'khusus_kiper' => true, 'petunjuk' => 'Jarak lemparan atau tendangan distribusi bola yang terarah dan akurat dalam meter.', 'sumber_norma' => 'Acuan distribusi kiper: Rebelo-Goncalves (2015, UC Portugal); rentang jarak 20-55m seed awal', 'urutan' => 17],
        ]);

        $posMap = DB::table('posisi')->pluck('id', 'kode')->toArray();
        $statMap = DB::table('stat')->pluck('id', 'kode')->toArray();
        $attrMap = DB::table('atribut')->pluck('id', 'kode')->toArray();

        $statAtribut = [
            ['PAC', 'KECEPATAN', 0.55], ['PAC', 'AKSELERASI', 0.45],
            ['SHO', 'SHOOTING', 1.00],
            ['PAS', 'PASSING', 0.70], ['PAS', 'VISI', 0.30],
            ['DRI', 'DRIBBLING', 1.00],
            ['DEF', 'TACKLING', 0.50], ['DEF', 'MARKING', 0.50],
            ['PHY', 'STAMINA', 0.40], ['PHY', 'LOMPAT', 0.30], ['PHY', 'DUEL_FISIK', 0.30],
            ['DIV', 'LOMPAT', 1.00],
            ['HAN', 'TANGKAPAN', 1.00],
            ['KIC', 'DISTRIBUSI', 1.00],
            ['REF', 'REFLEKS', 1.00],
            ['SPD', 'KECEPATAN', 1.00],
            ['POS', 'POSITIONING', 1.00],
        ];
        DB::table('stat_atribut')->insert(array_map(fn ($r) => [
            'id_stat' => $statMap[$r[0]],
            'id_atribut' => $attrMap[$r[1]],
            'bobot' => $r[2],
        ], $statAtribut));

        $aturan = [
            ['BEK_TENGAH', 'TINGGI', 0.60, 60, 'Bek tengah butuh postur tinggi untuk mengamankan kotak penalti'],
            ['BEK_TENGAH', 'HEADING', 0.70, 60, 'Kemampuan duel udara krusial untuk sapuan dan duel bola lambung'],
            ['BEK_TENGAH', 'TACKLING', 0.80, 60, 'Tackling bersih dan timing perebutan bola adalah atribut paling penting'],
            ['BEK_TENGAH', 'MARKING', 0.70, 60, 'Disiplin menjaga striker lawan dan menutup ruang tembak'],
            ['BEK_TENGAH', 'DUEL_FISIK', 0.60, 60, 'Kekuatan fisik menahan dorongan penyerang lawan'],

            ['BEK_SAYAP', 'KECEPATAN', 0.70, 60, 'Kecepatan tinggi untuk menyisir sisi lapangan dan transisi cepat'],
            ['BEK_SAYAP', 'STAMINA', 0.80, 60, 'Stamina prima diperlukan untuk kerja bolak-balik naik turun lapangan'],
            ['BEK_SAYAP', 'TACKLING', 0.60, 60, 'Kemampuan merebut bola dari winger lincah lawan'],
            ['BEK_SAYAP', 'PASSING', 0.50, 60, 'Umpan silang dan sirkulasi bola dari sisi lapangan'],
            ['BEK_SAYAP', 'DRIBBLING', 0.40, 60, 'Membawa bola keluar dari tekanan di garis tepi lapangan'],

            ['GELANDANG_BERTAHAN', 'PASSING', 0.70, 60, 'Pengatur ritme dan pembagi bola pertama dari lini belakang'],
            ['GELANDANG_BERTAHAN', 'STAMINA', 0.60, 60, 'Menjelajah area tengah untuk menutup celah antar lini'],
            ['GELANDANG_BERTAHAN', 'TACKLING', 0.70, 60, 'Memotong bola dan merebut penguasaan sebelum pertahanan akhir'],
            ['GELANDANG_BERTAHAN', 'MARKING', 0.60, 60, 'Mengunci playmaker lawan di zona tengah'],
            ['GELANDANG_BERTAHAN', 'VISI', 0.70, 60, 'Membaca arah aliran bola dan kesadaran spasial tingkat tinggi'],

            ['GELANDANG_SERANG', 'PASSING', 0.70, 60, 'Umpan terobosan mematikan dan kombinasi satu-dua sentuhan'],
            ['GELANDANG_SERANG', 'VISI', 0.80, 60, 'Visi tajam menemukan celah sempit di pertahanan lawan'],
            ['GELANDANG_SERANG', 'DRIBBLING', 0.70, 60, 'Melewati lawan di ruang sempit sepertiga akhir lapangan'],
            ['GELANDANG_SERANG', 'SHOOTING', 0.60, 60, 'Tembakan jarak jauh dan penyelesaian dari lini kedua'],
            ['GELANDANG_SERANG', 'KECEPATAN', 0.40, 60, 'Pergerakan cepat mengubah arah serangan saat counter-attack'],

            ['WINGER', 'KECEPATAN', 0.80, 60, 'Kecepatan sprint tinggi untuk meninggalkan bek sayap lawan'],
            ['WINGER', 'DRIBBLING', 0.80, 60, 'Kelincahan mengelabui lawan dalam duel satu lawan satu di sayap'],
            ['WINGER', 'AKSELERASI', 0.70, 60, 'Ledakan awal mengubah tempo serangan'],
            ['WINGER', 'STAMINA', 0.50, 60, 'Daya tahan melakukan sprint berulang sepanjang laga'],
            ['WINGER', 'SHOOTING', 0.50, 60, 'Penyelesaian peluang dari sudut sempit atau cut-inside'],

            ['STRIKER', 'SHOOTING', 0.80, 60, 'Akurasi penyelesaian akhir di dalam dan luar kotak penalti'],
            ['STRIKER', 'KECEPATAN', 0.60, 60, 'Kecepatan lolos dari jebakan offside dan menyambut umpan terobosan'],
            ['STRIKER', 'AKSELERASI', 0.50, 60, 'Reaksi cepat menyambar bola muntah atau bola liar'],
            ['STRIKER', 'DUEL_FISIK', 0.50, 60, 'Menahan bola dengan membelakangi gawang lawan'],
            ['STRIKER', 'HEADING', 0.40, 60, 'Menuntaskan umpan silang lewat sundulan terarah'],

            ['KIPER', 'REFLEKS', 0.80, 60, 'Kecepatan reaksi menepis bola jarak dekat'],
            ['KIPER', 'TANGKAPAN', 0.80, 60, 'Kekuatan dan kelengketan tangkapan agar bola tidak muntah'],
            ['KIPER', 'DISTRIBUSI', 0.50, 60, 'Akurasi lemparan atau tendangan memulai serangan balik'],
            ['KIPER', 'POSITIONING', 0.70, 60, 'Menutup sudut tembak penyerang lawan secara optimal'],
            ['KIPER', 'LOMPAT', 0.50, 60, 'Jangkauan lompatan mengamankan bola silang dan pojok atas'],
            ['KIPER', 'TINGGI', 0.60, 60, 'Postur tinggi memudahkan jangkauan seluruh area gawang'],
        ];
        DB::table('aturan_cf')->insert(array_map(fn ($r) => [
            'id_posisi' => $posMap[$r[0]],
            'id_atribut' => $attrMap[$r[1]],
            'cf_pakar' => $r[2],
            'ambang_skor' => $r[3],
            'keterangan' => $r[4],
            'aktif' => true,
        ], $aturan));

        $bobotOvr = [
            ['STRIKER', 'PAC', 0.20], ['STRIKER', 'SHO', 0.38], ['STRIKER', 'PAS', 0.06], ['STRIKER', 'DRI', 0.16], ['STRIKER', 'DEF', 0.02], ['STRIKER', 'PHY', 0.18],
            ['WINGER', 'PAC', 0.30], ['WINGER', 'SHO', 0.15], ['WINGER', 'PAS', 0.12], ['WINGER', 'DRI', 0.30], ['WINGER', 'DEF', 0.02], ['WINGER', 'PHY', 0.11],
            ['GELANDANG_SERANG', 'PAC', 0.10], ['GELANDANG_SERANG', 'SHO', 0.20], ['GELANDANG_SERANG', 'PAS', 0.30], ['GELANDANG_SERANG', 'DRI', 0.28], ['GELANDANG_SERANG', 'DEF', 0.02], ['GELANDANG_SERANG', 'PHY', 0.10],
            ['GELANDANG_BERTAHAN', 'PAC', 0.05], ['GELANDANG_BERTAHAN', 'SHO', 0.05], ['GELANDANG_BERTAHAN', 'PAS', 0.27], ['GELANDANG_BERTAHAN', 'DRI', 0.10], ['GELANDANG_BERTAHAN', 'DEF', 0.33], ['GELANDANG_BERTAHAN', 'PHY', 0.20],
            ['BEK_SAYAP', 'PAC', 0.22], ['BEK_SAYAP', 'SHO', 0.03], ['BEK_SAYAP', 'PAS', 0.15], ['BEK_SAYAP', 'DRI', 0.15], ['BEK_SAYAP', 'DEF', 0.25], ['BEK_SAYAP', 'PHY', 0.20],
            ['BEK_TENGAH', 'PAC', 0.10], ['BEK_TENGAH', 'SHO', 0.02], ['BEK_TENGAH', 'PAS', 0.08], ['BEK_TENGAH', 'DRI', 0.05], ['BEK_TENGAH', 'DEF', 0.45], ['BEK_TENGAH', 'PHY', 0.30],
            ['KIPER', 'REF', 0.25], ['KIPER', 'HAN', 0.25], ['KIPER', 'DIV', 0.15], ['KIPER', 'POS', 0.15], ['KIPER', 'KIC', 0.10], ['KIPER', 'SPD', 0.10],
        ];
        DB::table('bobot_ovr')->insert(array_map(fn ($r) => [
            'id_posisi' => $posMap[$r[0]],
            'id_stat' => $statMap[$r[1]],
            'bobot' => $r[2],
        ], $bobotOvr));

        DB::table('formasi')->insert([
            ['id' => 1, 'nama' => '4-3-3'],
            ['id' => 2, 'nama' => '4-4-2'],
            ['id' => 3, 'nama' => '3-5-2'],
            ['id' => 4, 'nama' => '4-2-3-1'],
        ]);

        $slots = [

            [1, 'GK', 'KIPER', 50, 92, 1], [1, 'LB', 'BEK_SAYAP', 14, 72, 2], [1, 'CB1', 'BEK_TENGAH', 37, 76, 3], [1, 'CB2', 'BEK_TENGAH', 63, 76, 4], [1, 'RB', 'BEK_SAYAP', 86, 72, 5],
            [1, 'DM', 'GELANDANG_BERTAHAN', 50, 58, 6], [1, 'CM1', 'GELANDANG_SERANG', 30, 44, 7], [1, 'CM2', 'GELANDANG_SERANG', 70, 44, 8], [1, 'LW', 'WINGER', 16, 22, 9], [1, 'ST', 'STRIKER', 50, 14, 10], [1, 'RW', 'WINGER', 84, 22, 11],

            [2, 'GK', 'KIPER', 50, 92, 1], [2, 'LB', 'BEK_SAYAP', 14, 74, 2], [2, 'CB1', 'BEK_TENGAH', 38, 76, 3], [2, 'CB2', 'BEK_TENGAH', 62, 76, 4], [2, 'RB', 'BEK_SAYAP', 86, 74, 5],
            [2, 'LM', 'WINGER', 16, 50, 6], [2, 'DM', 'GELANDANG_BERTAHAN', 38, 54, 7], [2, 'AM', 'GELANDANG_SERANG', 62, 54, 8], [2, 'RM', 'WINGER', 84, 50, 9], [2, 'ST1', 'STRIKER', 38, 20, 10], [2, 'ST2', 'STRIKER', 62, 20, 11],

            [3, 'GK', 'KIPER', 50, 92, 1], [3, 'LCB', 'BEK_TENGAH', 25, 78, 2], [3, 'CB', 'BEK_TENGAH', 50, 80, 3], [3, 'RCB', 'BEK_TENGAH', 75, 78, 4], [3, 'LWB', 'BEK_SAYAP', 12, 54, 5],
            [3, 'DM', 'GELANDANG_BERTAHAN', 50, 60, 6], [3, 'RWB', 'BEK_SAYAP', 88, 54, 7], [3, 'AM1', 'GELANDANG_SERANG', 32, 42, 8], [3, 'AM2', 'GELANDANG_SERANG', 68, 42, 9], [3, 'ST1', 'STRIKER', 38, 18, 10], [3, 'ST2', 'STRIKER', 62, 18, 11],

            [4, 'GK', 'KIPER', 50, 92, 1], [4, 'LB', 'BEK_SAYAP', 14, 76, 2], [4, 'CB1', 'BEK_TENGAH', 38, 78, 3], [4, 'CB2', 'BEK_TENGAH', 62, 78, 4], [4, 'RB', 'BEK_SAYAP', 86, 76, 5],
            [4, 'DM1', 'GELANDANG_BERTAHAN', 36, 60, 6], [4, 'DM2', 'GELANDANG_BERTAHAN', 64, 60, 7], [4, 'LAM', 'WINGER', 18, 38, 8], [4, 'CAM', 'GELANDANG_SERANG', 50, 36, 9], [4, 'RAM', 'WINGER', 82, 38, 10], [4, 'ST', 'STRIKER', 50, 16, 11],
        ];
        DB::table('formasi_slot')->insert(array_map(fn ($r) => [
            'id_formasi' => $r[0],
            'kode_slot' => $r[1],
            'id_posisi' => $posMap[$r[2]],
            'x' => $r[3],
            'y' => $r[4],
            'urutan' => $r[5],
        ], $slots));

        if (DB::table('admin_user')->count() === 0) {
            DB::table('admin_user')->insert([
                'username' => env('ADMIN_USERNAME', 'admin'),
                'password_hash' => Hash::make(env('ADMIN_PASSWORD', 'admin_pakar_bola')),
            ]);
        }
    }
}
