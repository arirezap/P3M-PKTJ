<?php

namespace Database\Seeders;

use App\Models\Collaboration;
use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalBudget;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMember;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProposalDummyWorkflowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Pastikan direktori penyimpanan berkas publik tersedia
        $disk = Storage::disk('public');
        foreach (['proposals', 'monev', 'final-reports'] as $dir) {
            if (! $disk->exists($dir)) {
                $disk->makeDirectory($dir);
            }
        }

        // 2. Buat berkas PDF dummy valid 1 halaman agar tautan unduh di browser berfungsi
        $dummyPdfContent = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/MediaBox[0 0 595 842]/Parent 2 0 R/Resources<<>>>>endobj\nxref\n0 4\n0000000000 65535 f \n0000000009 00000 n \n0000000052 00000 n \n0000000101 00000 n \ntrailer<</Size 4/Root 1 0 R>>\nstartxref\n178\n%%EOF\n";

        $sampleFiles = [
            'proposals/proposal_penelitian_dummy.pdf',
            'proposals/revisi_penelitian_dummy.pdf',
            'proposals/proposal_pkm_dummy.pdf',
            'proposals/revisi_pkm_dummy.pdf',
            'monev/laporan_kemajuan_dummy.pdf',
            'monev/bukti_luaran_dummy.pdf',
            'final-reports/laporan_akhir_dummy.pdf',
            'final-reports/revisi_laporan_dummy.pdf',
            'final-reports/bukti_spj_dummy.pdf',
        ];

        foreach ($sampleFiles as $fPath) {
            if (! $disk->exists($fPath)) {
                $disk->put($fPath, $dummyPdfContent);
            }
        }

        // 3. Ambil data master prodi, dosen, reviewer, dan mitra kerjasama
        $prodis = Prodi::all()->keyBy('kode_prodi');
        $rstj = $prodis->get('RSTJ') ?? Prodi::first();
        $tro = $prodis->get('TRO') ?? Prodi::first();
        $to = $prodis->get('TO') ?? Prodi::first();

        $lecturers = User::where('role', 'dosen')->get();
        if ($lecturers->isEmpty()) {
            $lecturers = User::all();
        }

        $reviewers = User::where(function ($q) {
            $q->where('role', 'reviewer')->orWhereJsonContains('roles', 'reviewer');
        })->get();

        if ($reviewers->isEmpty()) {
            $reviewers = $lecturers;
        }

        $collaborations = Collaboration::all();

        // 4. Dataset Komprehensif Usulan Penelitian (10 Usulan Mencakup 7 Status & 4 Tab Meja Kerja)
        $penelitianData = [
            [
                'kode_usulan' => 'LIT-2026-001',
                'judul' => 'Analisis Karakteristik Geometrik dan Kecepatan Operasional pada Titik Rawan Kecelakaan Jalur Pantura Tegal',
                'abstrak' => 'Penelitian ini bertujuan menganalisis korelasi antara jari-jari tikungan, kemiringan melintang, dan kecepatan operasional kendaraan berat terhadap angka kecelakaan di ruas jalur Pantura Tegal.',
                'prodi_id' => $rstj->id,
                'skema' => 'Penelitian Terapan',
                'total_anggaran' => 35000000,
                'status' => 'diajukan',
                'waiting_days' => 5,
                'has_reviewer' => false,
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'LIT-2026-002',
                'judul' => 'Pengembangan Purwarupa Sistem Pengereman Regeneratif Berbasis Mikrokontroler pada Kendaraan Listrik Taruna',
                'abstrak' => 'Riset terapan berfokus pada efisiensi pemulihan energi kinetik saat pengereman kendaraan listrik prototipe kampus untuk menambah jarak tempuh operasional baterai lithium.',
                'prodi_id' => $tro->id,
                'skema' => 'Penelitian Terapan',
                'total_anggaran' => 45000000,
                'status' => 'diajukan',
                'waiting_days' => 1,
                'has_reviewer' => false,
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'LIT-2026-003',
                'judul' => 'Uji Emisi Gas Buang dan Performa Daya Mesin Diesel Menggunakan Campuran Bahan Bakar Biodiesel B40',
                'abstrak' => 'Eksperimen laboratorium pengujian opasitas asap, konsumsi bahan bakar spesifik, dan torsi mesin diesel kendaraan niaga dengan variasi suhu injeksi bahan bakar B40.',
                'prodi_id' => $to->id,
                'skema' => 'Penelitian Vokasi',
                'total_anggaran' => 28000000,
                'status' => 'verifikasi_administrasi',
                'waiting_days' => 4,
                'has_reviewer' => false,
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'LIT-2026-004',
                'judul' => 'Implementasi Jaringan Syaraf Tiruan untuk Deteksi Otomatis Kerusakan Retak dan Lubang Perkerasan Jalan',
                'abstrak' => 'Pemanfaatan model computer vision YOLOv8 yang terpasang pada kamera inspeksi kendaraan patroli untuk inventarisasi kondisi perkerasan jalan secara otomatis dan real-time.',
                'prodi_id' => $rstj->id,
                'skema' => 'Penelitian Terapan',
                'total_anggaran' => 40000000,
                'status' => 'sedang_direview',
                'waiting_days' => 6,
                'has_reviewer' => true,
                'persetujuan_komitmen' => true,
                'deadline_days' => 8,
                'review_score' => 83.50,
                'catatan_reviewer' => 'Metodologi pengumpulan data citra jalan sudah terstruktur. Disarankan menambah variasi kondisi pencahayaan malam hari.',
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'LIT-2026-005',
                'judul' => 'Desain Sistem Manajemen Termal Baterai Kendaraan Listrik untuk Mencegah Thermal Runaway pada Iklim Tropis',
                'abstrak' => 'Perancangan pendingin aktif berbasis heat pipe dan sirkulasi cairan untuk menjaga stabilitas temperatur baterai pack pada suhu lingkungan tinggi di atas 35 derajat celcius.',
                'prodi_id' => $tro->id,
                'skema' => 'Penelitian DIPA',
                'total_anggaran' => 38000000,
                'status' => 'sedang_direview',
                'waiting_days' => 7,
                'has_reviewer' => true,
                'persetujuan_komitmen' => false,
                'deadline_days' => -1,
                'review_score' => 79.00,
                'catatan_reviewer' => 'Menunggu konfirmasi kesediaan penilai untuk penilaian putaran kedua.',
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'LIT-2026-006',
                'judul' => 'Kajian Penurunan Tekanan Ban Truk Muatan Pasir terhadap Tingkat Konsumsi Bahan Bakar dan Risiko Pecah Ban',
                'abstrak' => 'Studi lapangan pengukuran temperatur dinding samping ban dan konsumsi BBM truk angkutan pasir di jalur Pantura pada kondisi tekanan standar versus deflasi 20%.',
                'prodi_id' => $to->id,
                'skema' => 'Penelitian DIPA',
                'total_anggaran' => 26000000,
                'status' => 'revisi',
                'waiting_days' => 10,
                'has_reviewer' => true,
                'persetujuan_komitmen' => true,
                'deadline_days' => 3,
                'review_score' => 74.00,
                'catatan_reviewer' => 'Perlu penyesuaian instrumen pengukur tekanan ban agar menggunakan sensor digital terkalibrasi.',
                'file_revisi' => 'proposals/revisi_penelitian_dummy.pdf',
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'LIT-2026-007',
                'judul' => 'Model Deteksi Kantuk Pengemudi Bus Antarkota Berbasis Variabilitas Detak Jantung dan Kedipan Mata',
                'abstrak' => 'Pengembangan smart wearable sensor dan kamera eye-tracking untuk mendeteksi microsleep pada pengemudi bus jarak jauh malam hari demi pencegahan fatalitas tabrakan belakang.',
                'prodi_id' => $rstj->id,
                'skema' => 'Penelitian Terapan',
                'total_anggaran' => 48000000,
                'status' => 'diterima',
                'waiting_days' => 14,
                'has_reviewer' => true,
                'persetujuan_komitmen' => true,
                'deadline_days' => 0,
                'review_score' => 88.50,
                'catatan_reviewer' => 'Usulan penelitian sangat aplikatif dan relevan dengan fokus keselamatan transportasi jalan. Lolos didanai.',
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'LIT-2026-008',
                'judul' => 'Rancang Bangun Alat Uji Kelayakan Lampu Utama Kendaraan Bermotor Otomatis Berbasis Sensor Luxmeter',
                'abstrak' => 'Pembuatan purwarupa alat uji berkala kendaraan bermotor portabel untuk mengukur intensitas cahaya dan deviasi sudut penyinaran lampu utama secara cepat dan presisi.',
                'prodi_id' => $tro->id,
                'skema' => 'Penelitian Terapan',
                'total_anggaran' => 45000000,
                'status' => 'pelaksanaan',
                'waiting_days' => 30,
                'has_reviewer' => true,
                'persetujuan_komitmen' => true,
                'deadline_days' => 0,
                'review_score' => 87.00,
                'catatan_reviewer' => 'Tahap perakitan sensor hardware selesai 60%. Lanjutkan ke pengujian kalibrasi laboratorium.',
                'has_monev' => true,
                'monev_status' => 'dalam_penilaian',
                'monev_score' => 86.50,
                'catatan_monev' => 'Kemajuan capaian luaran antara sesuai jadwal. Pengambilan data lapangan telah mencapai 70%.',
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'LIT-2026-009',
                'judul' => 'Evaluasi Efektivitas Marka Kejut dan Rambu Peringatan Dini pada Kawasan Rawan Kecelakaan Tol Pejagan-Pemalang',
                'abstrak' => 'Evaluasi komparasi angka kecelakaan tabrak belakang sebelum dan sesudah pemasangan marka kejut transversal di titik rawan kantuk jalan tol Pejagan-Pemalang.',
                'prodi_id' => $rstj->id,
                'skema' => 'Penelitian Terapan',
                'total_anggaran' => 42000000,
                'status' => 'archive',
                'waiting_days' => 90,
                'has_reviewer' => true,
                'persetujuan_komitmen' => true,
                'deadline_days' => 0,
                'review_score' => 91.00,
                'catatan_reviewer' => 'Penelitian telah tuntas 100%. Luaran artikel jurnal nasional terakreditasi telah diterbitkan.',
                'has_monev' => true,
                'monev_status' => 'selesai',
                'monev_score' => 89.00,
                'catatan_monev' => 'Evaluasi monev lapangan memuaskan, seluruh data empiris terverifikasi valid.',
                'has_final' => true,
                'final_status' => 'diterima',
                'final_score' => 92.00,
                'catatan_final' => 'Dokumentasi arsip lengkap, laporan akhir dan SPJ keuangan 100% tuntas disetujui.',
            ],
            [
                'kode_usulan' => 'LIT-2026-010',
                'judul' => 'Analisis Pengaruh Variasi Beban Muatan terhadap Keausan Komponen Suspensi Pegas Daun Kendaraan Angkutan Barang',
                'abstrak' => 'Analisis tegangan geser dan deformasi plastis pada pegas daun truk engkel akibat fenomena overload dan overdimension (ODOL) di wilayah Pantura.',
                'prodi_id' => $to->id,
                'skema' => 'Penelitian Vokasi',
                'total_anggaran' => 30000000,
                'status' => 'archive',
                'waiting_days' => 85,
                'has_reviewer' => true,
                'persetujuan_komitmen' => true,
                'deadline_days' => 0,
                'review_score' => 88.00,
                'catatan_reviewer' => 'Analisis material tuntas dengan hasil pengujian metalografi dan kekerasan bahan yang komprehensif.',
                'has_monev' => true,
                'monev_status' => 'selesai',
                'monev_score' => 87.50,
                'catatan_monev' => 'Laporan kemajuan pengujian laboratorium selesai tepat waktu.',
                'has_final' => true,
                'final_status' => 'diterima',
                'final_score' => 89.50,
                'catatan_final' => 'Seluruh dokumen pertanggungjawaban fisik dan SPJ keuangan telah memenuhi regulasi.',
            ],
        ];

        // 5. Dataset Komprehensif Usulan PkM (10 Usulan Mencakup 7 Status & 4 Tab Meja Kerja)
        $pkmData = [
            [
                'kode_usulan' => 'PKM-2026-001',
                'judul' => 'Penyuluhan dan Pemasangan Cermin Tikungan untuk Peningkatan Keselamatan Jalan Desa Margasari',
                'abstrak' => 'Program kemitraan masyarakat untuk mengatasi titik buta (blind spot) pada persimpangan padat pemukiman di Desa Margasari melalui pemasangan cermin cembung dan marka peringatan.',
                'prodi_id' => $rstj->id,
                'skema' => 'Pengabdian Desa Binaan',
                'nama_mitra' => 'Pemerintah Desa Margasari Kabupaten Tegal',
                'total_anggaran' => 18000000,
                'status' => 'diajukan',
                'waiting_days' => 6,
                'has_reviewer' => false,
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'PKM-2026-002',
                'judul' => 'Pelatihan Perawatan Preventif Kendaraan Angkutan Pedesaan untuk Menekan Angka Mogok Operasional',
                'abstrak' => 'Bimbingan teknis bagi para sopir angkutan pedesaan mengenai pemeriksaan harian fluida mesin, kondisi rem, dan ban demi kelancaran mobilitas ekonomi warga desa.',
                'prodi_id' => $tro->id,
                'skema' => 'Pengabdian Kemitraan',
                'nama_mitra' => 'Paguyuban Pengemudi Angkutan Pedesaan Margadana',
                'total_anggaran' => 20000000,
                'status' => 'diajukan',
                'waiting_days' => 1,
                'has_reviewer' => false,
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'PKM-2026-003',
                'judul' => 'Pelatihan Teknisi Bengkel Rakyat Sepeda Motor Listrik Konversi di Wilayah Pantura Barat',
                'abstrak' => 'Peningkatan kapasitas mekanik bengkel motor mandiri dalam mendiagnosis kelistrikan baterai pack, motor brushless, dan controller kendaraan roda dua ramah lingkungan.',
                'prodi_id' => $to->id,
                'skema' => 'Pengabdian Kemitraan UMKM',
                'nama_mitra' => 'Kelompok Bengkel Rakyat Pantura Barat',
                'total_anggaran' => 22000000,
                'status' => 'verifikasi_administrasi',
                'waiting_days' => 3,
                'has_reviewer' => false,
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'PKM-2026-004',
                'judul' => 'Sosialisasi Tata Cara Pengikatan Muatan (*Cargo Securing*) Sesuai Standar Keselamatan Angkutan Barang',
                'abstrak' => 'Edukasi dan praktik langsung penggunaan tali lashing ratchet, rantai pengikat, dan penghalang muatan bagi awak pengemudi truk barang di terminal kargo Tegal.',
                'prodi_id' => $rstj->id,
                'skema' => 'Pengabdian Kemitraan',
                'nama_mitra' => 'Asosiasi Pengusaha Truk Indonesia (APTRINDO) Cabang Tegal',
                'total_anggaran' => 25000000,
                'status' => 'sedang_direview',
                'waiting_days' => 5,
                'has_reviewer' => true,
                'persetujuan_komitmen' => true,
                'deadline_days' => 9,
                'review_score' => 84.50,
                'catatan_reviewer' => 'Program pengabdian sangat relevan dengan pencegahan muatan tumpah di jalan tol dan arteri pantura.',
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'PKM-2026-005',
                'judul' => 'Pendampingan Standar Uji Emisi Gas Buang Kendaraan Bermotor bagi Guru Sekolah Menengah Kejuruan Otomotif',
                'abstrak' => 'Workshop peningkatan kompetensi instruktur SMK Otomotif dalam mengoperasikan alat gas analyzer 4-gas dan smoke opacity meter sesuai regulasi Kementerian Lingkungan Hidup.',
                'prodi_id' => $tro->id,
                'skema' => 'Pengabdian Kemitraan Vokasi',
                'nama_mitra' => 'Musyawarah Guru Mata Pelajaran (MGMP) Otomotif SMK Slawi',
                'total_anggaran' => 24000000,
                'status' => 'sedang_direview',
                'waiting_days' => 8,
                'has_reviewer' => true,
                'persetujuan_komitmen' => false,
                'deadline_days' => 0,
                'review_score' => 80.00,
                'catatan_reviewer' => 'Menunggu verifikasi kesediaan reviewer penilai untuk penilaian rubrik kemitraan.',
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'PKM-2026-006',
                'judul' => 'Penataan Manajemen Parkir dan Rekayasa Sirkulasi Lalu Lintas Kawasan Wisata Dataran Tinggi Guci',
                'abstrak' => 'Pendampingan bagi pengelola kawasan wisata alam Guci dalam mengatur kanalisasi antrean kendaraan dan rekayasa satu arah saat akhir pekan guna meminimalisir kemacetan.',
                'prodi_id' => $rstj->id,
                'skema' => 'Pengabdian Desa Binaan',
                'nama_mitra' => 'Kelompok Sadar Wisata (Pokdarwis) Guci Indah Tegal',
                'total_anggaran' => 26000000,
                'status' => 'revisi',
                'waiting_days' => 9,
                'has_reviewer' => true,
                'persetujuan_komitmen' => true,
                'deadline_days' => 4,
                'review_score' => 75.50,
                'catatan_reviewer' => 'Mohon tambahkan denah rincian layout kantong parkir sementara pada lampiran berkas usulan.',
                'file_revisi' => 'proposals/revisi_pkm_dummy.pdf',
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'PKM-2026-007',
                'judul' => 'Edukasi Defensive Riding dan Penggunaan Perlengkapan Keselamatan Berkendara Berstandar SNI bagi Komunitas Ojek',
                'abstrak' => 'Pemberian materi keselamatan berkendara defensif, postur berkendara aman, dan teknik pengereman darurat bagi para pengemudi ojek pangkalan di kawasan stasiun dan terminal Tegal.',
                'prodi_id' => $tro->id,
                'skema' => 'Pengabdian Kemitraan',
                'nama_mitra' => 'Komunitas Ojek Pangkalan Margadana Sejahtera',
                'total_anggaran' => 20000000,
                'status' => 'diterima',
                'waiting_days' => 15,
                'has_reviewer' => true,
                'persetujuan_komitmen' => true,
                'deadline_days' => 0,
                'review_score' => 89.00,
                'catatan_reviewer' => 'Usulan PkM sangat berdampak positif bagi keselamatan pengemudi transportasi rakyat. Lolos didanai.',
                'has_monev' => false,
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'PKM-2026-008',
                'judul' => 'Pendampingan Standar Pengujian Emisi Gas Buang Kendaraan Bermotor untuk Bengkel Mitra Rakyat',
                'abstrak' => 'Implementasi modul panduan praktis perawatan berkala karburator dan injeksi untuk menekan kadar karbon monoksida (CO) dan hidrokarbon (HC) pada kendaraan masyarakat.',
                'prodi_id' => $to->id,
                'skema' => 'Pengabdian Kemitraan UMKM',
                'nama_mitra' => 'Bengkel Mandiri Motor Margadana Tegal',
                'total_anggaran' => 25000000,
                'status' => 'pelaksanaan',
                'waiting_days' => 28,
                'has_reviewer' => true,
                'persetujuan_komitmen' => true,
                'deadline_days' => 0,
                'review_score' => 88.00,
                'catatan_reviewer' => 'Program kemitraan bengkel rakyat berjalan tertib dan tepat sasaran.',
                'has_monev' => true,
                'monev_status' => 'dalam_penilaian',
                'monev_score' => 87.50,
                'catatan_monev' => 'Pelaksanaan bimbingan teknis di bengkel mitra telah berlangsung untuk 25 teknisi dengan antusiasme tinggi.',
                'has_final' => false,
            ],
            [
                'kode_usulan' => 'PKM-2026-009',
                'judul' => 'Pelatihan Keselamatan Berkendara dan Manajemen Pelayanan Ramah Penumpang bagi Pengemudi Angkot Tegal',
                'abstrak' => 'Pelatihan komprehensif etika berkendara tidak ugal-ugalan, kepatuhan berhenti di halte, dan pelayanan ramah bagi lansia serta disabilitas untuk meningkatkan kembali minat warga naik angkot.',
                'prodi_id' => $rstj->id,
                'skema' => 'Pengabdian Kemitraan',
                'nama_mitra' => 'Koperasi Angkutan Kota (Kopata) Kota Tegal',
                'total_anggaran' => 25000000,
                'status' => 'archive',
                'waiting_days' => 95,
                'has_reviewer' => true,
                'persetujuan_komitmen' => true,
                'deadline_days' => 0,
                'review_score' => 92.00,
                'catatan_reviewer' => 'Program PkM berhasil meningkatkan kesadaran keselamatan awak angkutan kota secara terukur.',
                'has_monev' => true,
                'monev_status' => 'selesai',
                'monev_score' => 90.00,
                'catatan_monev' => 'Monitoring lapangan menunjukkan kepuasan mitra 96% dan modul pelatihan telah diadopsi Kopata.',
                'has_final' => true,
                'final_status' => 'diterima',
                'final_score' => 93.50,
                'catatan_final' => 'Dokumentasi arsip kegiatan lengkap. Seluruh luaran TTG dan video tutorial telah terarsip rapi.',
            ],
            [
                'kode_usulan' => 'PKM-2026-010',
                'judul' => 'Pelatihan Wirausaha Servis Ringan dan Tune-Up Sepeda Motor bagi Karang Taruna Kelurahan Margadana',
                'abstrak' => 'Pemberdayaan pemuda usia produktif melalui kursus intensif servis berkala sepeda motor, ganti oli, dan pembersihan filter udara untuk mencetak wirausahawan mandiri.',
                'prodi_id' => $to->id,
                'skema' => 'Pengabdian Desa Binaan',
                'nama_mitra' => 'Karang Taruna Tunas Harapan Kelurahan Margadana',
                'total_anggaran' => 22000000,
                'status' => 'archive',
                'waiting_days' => 88,
                'has_reviewer' => true,
                'persetujuan_komitmen' => true,
                'deadline_days' => 0,
                'review_score' => 89.50,
                'catatan_reviewer' => 'Pelatihan melahirkan 3 kelompok rintisan usaha bengkel servis cepat di desa binaan.',
                'has_monev' => true,
                'monev_status' => 'selesai',
                'monev_score' => 88.00,
                'catatan_monev' => 'Monev mencatat partisipasi 30 pemuda dengan tingkat kelulusan praktik 100%.',
                'has_final' => true,
                'final_status' => 'diterima',
                'final_score' => 91.00,
                'catatan_final' => 'Realisasi anggaran 100% tuntas dengan berkas SPJ yang lengkap dan sah.',
            ],
        ];

        // 6. Buat Data Usulan Penelitian
        foreach ($penelitianData as $idx => $p) {
            $dosen = $lecturers[$idx % $lecturers->count()];
            $collab = $collaborations->isNotEmpty() ? $collaborations[$idx % $collaborations->count()] : null;

            $proposal = Proposal::updateOrCreate(
                ['kode_usulan' => $p['kode_usulan']],
                [
                    'jenis' => 'penelitian',
                    'judul' => $p['judul'],
                    'abstrak' => $p['abstrak'],
                    'kata_kunci' => 'Transportasi, Keselamatan, PKTJ, Teknologi Terapan, Riset Vokasi',
                    'bidang_fokus' => 'Teknologi dan Manajemen Transportasi Darat',
                    'lama_kegiatan_tahun' => 1,
                    'topik_kegiatan' => 'Keselamatan dan Rekayasa Kendaraan',
                    'lokasi_kegiatan' => 'Kota Tegal dan Jalur Pantura Jawa Tengah',
                    'prodi_id' => $p['prodi_id'],
                    'collaboration_id' => $collab?->id,
                    'user_id' => $dosen->id,
                    'tahun_anggaran' => 2026,
                    'skema' => $p['skema'],
                    'sumber_dana' => 'DIPA PKTJ',
                    'total_anggaran' => $p['total_anggaran'],
                    'bank_nama' => 'Bank Mandiri',
                    'bank_rekening' => '13600'.str_pad((string) ($idx + 1000), 8, '0', STR_PAD_LEFT),
                    'bank_pemilik' => $dosen->name,
                    'file_proposal' => 'proposals/proposal_penelitian_dummy.pdf',
                    'file_revisi' => $p['file_revisi'] ?? null,
                    'nama_berkas_proposal' => 'Proposal_Penelitian_'.$p['kode_usulan'].'.pdf',
                    'persetujuan_konfirmasi' => true,
                    'status' => $p['status'],
                    'catatan_admin' => $p['status'] === 'archive' ? 'Kegiatan penelitian telah selesai dan seluruh dokumen diarsipkan.' : null,
                ]
            );

            // Sesuaikan tanggal pembuatan untuk simulasi lama waktu tunggu
            $proposal->created_at = now()->subDays($p['waiting_days']);
            $proposal->save();

            $this->seedMembersAndBudgets($proposal, $dosen, $lecturers);

            // Penugasan Reviewer & Hasil Evaluasi
            if (! empty($p['has_reviewer'])) {
                $reviewer = $reviewers[$idx % $reviewers->count()];
                $deadline = now()->addDays($p['deadline_days'])->toDateString();

                ProposalReview::updateOrCreate(
                    [
                        'proposal_id' => $proposal->id,
                        'reviewer_id' => $reviewer->id,
                    ],
                    [
                        'skor_urgensi' => 6.00,
                        'skor_metodologi' => 6.00,
                        'skor_kelayakan_rab' => 5.00,
                        'skor_luaran' => 6.00,
                        'total_skor' => $p['review_score'] ?? 85.00,
                        'catatan_reviewer' => $p['catatan_reviewer'] ?? 'Metodologi penelitian telah memenuhi panduan.',
                        'rekomendasi' => in_array($p['status'], ['diterima', 'pelaksanaan', 'archive']) ? 'Diterima Tuntas' : (in_array($p['status'], ['revisi']) ? 'Perlu Perbaikan' : 'Sedang Dinilai'),
                        'status_review' => in_array($p['status'], ['diterima', 'pelaksanaan', 'archive']) ? 'selesai' : 'menunggu',
                        'persetujuan_komitmen' => $p['persetujuan_komitmen'] ?? true,
                        'disetujui_review_at' => ! empty($p['persetujuan_komitmen']) ? now()->subDays(2) : null,
                        'batas_waktu_review' => $deadline,
                    ]
                );
            }

            // Monev Lapangan
            if (! empty($p['has_monev'])) {
                ProposalMonev::updateOrCreate(
                    ['proposal_id' => $proposal->id],
                    [
                        'user_id' => $dosen->id,
                        'capaian_penelitian' => '75%',
                        'publikasi_ilmiah' => 'Draf Naskah Selesai',
                        'pemakalah_ilmiah' => 'Terdaftar Seminar Nasional',
                        'hki' => 'Pendaftaran Draf Hak Cipta',
                        'teknologi_tepat_guna' => 'Prototipe Alat Selesai 80%',
                        'produk_purwarupa' => 'Fungsi Sensor Terkalibrasi',
                        'buku_ajar' => 'Draf Monograf Bab 1-3',
                        'kegiatan_terlaksana' => 'Pengambilan data lapangan di 5 lokasi pengamatan terlaksana sesuai rencana kerja.',
                        'kesesuaian_waktu' => 'Sesuai dengan timeline matriks jadwal kegiatan tahunan.',
                        'kesesuaian_metode' => 'Metode kalibrasi alat dan sampling kuantitatif berjalan konsisten.',
                        'kesesuaian_personalia' => 'Semua anggota dosen dan taruna aktif berkontribusi.',
                        'kesesuaian_anggaran' => 'Realisasi anggaran termin pertama 70% terserap akuntabel.',
                        'kesesuaian_sarpras' => 'Fasilitas laboratorium keselamatan transportasi PKTJ mendukung optimal.',
                        'kesesuaian_target' => 'Target capaian antara terpenuhi.',
                        'file_bukti_luaran' => 'monev/bukti_luaran_dummy.pdf',
                        'status_monev' => $p['monev_status'] ?? 'dalam_penilaian',
                        'total_skor_monev' => $p['monev_score'] ?? 85.00,
                        'catatan_reviewer' => $p['catatan_monev'] ?? 'Monev berjalan dengan hasil baik.',
                        'tanggal_monev' => now()->subDays(10),
                    ]
                );
            }

            // Laporan Akhir & SPJ 100%
            if (! empty($p['has_final'])) {
                ProposalFinalReport::updateOrCreate(
                    ['proposal_id' => $proposal->id],
                    [
                        'user_id' => $dosen->id,
                        'file_laporan_akhir' => 'final-reports/laporan_akhir_dummy.pdf',
                        'file_revisi_laporan' => 'final-reports/revisi_laporan_dummy.pdf',
                        'ringkasan_hasil' => 'Penelitian telah menyelesaikan seluruh pengujian empiris dan menghasilkan rekomendasi teknis keselamatan transportasi jalan.',
                        'perubahan_anggota' => 'Tidak ada perubahan susunan tim pelaksana.',
                        'total_realisasi_anggaran' => $p['total_anggaran'],
                        'file_bukti_spj' => 'final-reports/bukti_spj_dummy.pdf',
                        'capaian_luaran' => [
                            'jurnal' => ['nama_jurnal' => 'Jurnal Keselamatan Transportasi Jalan', 'doi_url' => 'https://doi.org/10.1234/pktj.2026.001'],
                            'hki' => ['nomor_pendaftaran' => 'EC00202600123'],
                        ],
                        'status_laporan' => $p['final_status'] ?? 'diterima',
                        'total_skor_laporan' => $p['final_score'] ?? 90.00,
                        'catatan_reviewer' => $p['catatan_final'] ?? 'Laporan akhir dan bukti luaran telah memenuhi kriteria kelulusan.',
                        'tanggal_penyerahan' => now()->subDays(5),
                    ]
                );
            }
        }

        // 7. Buat Data Usulan PkM
        foreach ($pkmData as $idx => $p) {
            $dosen = $lecturers[($idx + 3) % $lecturers->count()];
            $collab = $collaborations->isNotEmpty() ? $collaborations[($idx + 2) % $collaborations->count()] : null;

            $proposal = Proposal::updateOrCreate(
                ['kode_usulan' => $p['kode_usulan']],
                [
                    'jenis' => 'pengabdian',
                    'judul' => $p['judul'],
                    'abstrak' => $p['abstrak'],
                    'kata_kunci' => 'Pengabdian Masyarakat, Keselamatan, Desa Binaan, Bengkel Rakyat, PKTJ',
                    'bidang_fokus' => 'Pengembangan Wilayah dan Pelayanan Transportasi Berkelanjutan',
                    'lama_kegiatan_tahun' => 1,
                    'topik_kegiatan' => 'Kemitraan Masyarakat dan Edukasi Transportasi',
                    'lokasi_kegiatan' => 'Wilayah Kemitraan PKTJ Tegal',
                    'prodi_id' => $p['prodi_id'],
                    'collaboration_id' => $collab?->id,
                    'user_id' => $dosen->id,
                    'tahun_anggaran' => 2026,
                    'skema' => $p['skema'],
                    'nama_mitra' => $p['nama_mitra'],
                    'sumber_dana' => 'DIPA PKTJ',
                    'total_anggaran' => $p['total_anggaran'],
                    'bank_nama' => 'Bank BNI',
                    'bank_rekening' => '08900'.str_pad((string) ($idx + 2000), 8, '0', STR_PAD_LEFT),
                    'bank_pemilik' => $dosen->name,
                    'file_proposal' => 'proposals/proposal_pkm_dummy.pdf',
                    'file_revisi' => $p['file_revisi'] ?? null,
                    'nama_berkas_proposal' => 'Proposal_PkM_'.$p['kode_usulan'].'.pdf',
                    'persetujuan_konfirmasi' => true,
                    'status' => $p['status'],
                    'catatan_admin' => $p['status'] === 'archive' ? 'Kegiatan PkM telah selesai dan seluruh dokumen diarsipkan.' : null,
                ]
            );

            // Sesuaikan tanggal pembuatan untuk simulasi lama waktu tunggu
            $proposal->created_at = now()->subDays($p['waiting_days']);
            $proposal->save();

            $this->seedMembersAndBudgets($proposal, $dosen, $lecturers);

            // Penugasan Reviewer & Evaluasi
            if (! empty($p['has_reviewer'])) {
                $reviewer = $reviewers[($idx + 1) % $reviewers->count()];
                $deadline = now()->addDays($p['deadline_days'])->toDateString();

                ProposalReview::updateOrCreate(
                    [
                        'proposal_id' => $proposal->id,
                        'reviewer_id' => $reviewer->id,
                    ],
                    [
                        'skor_urgensi' => 6.00,
                        'skor_metodologi' => 6.00,
                        'skor_kelayakan_rab' => 6.00,
                        'skor_luaran' => 6.00,
                        'total_skor' => $p['review_score'] ?? 86.00,
                        'catatan_reviewer' => $p['catatan_reviewer'] ?? 'Aspek kemitraan dan dampak masyarakat sangat baik.',
                        'rekomendasi' => in_array($p['status'], ['diterima', 'pelaksanaan', 'archive']) ? 'Diterima Tuntas' : (in_array($p['status'], ['revisi']) ? 'Perlu Perbaikan' : 'Sedang Dinilai'),
                        'status_review' => in_array($p['status'], ['diterima', 'pelaksanaan', 'archive']) ? 'selesai' : 'menunggu',
                        'persetujuan_komitmen' => $p['persetujuan_komitmen'] ?? true,
                        'disetujui_review_at' => ! empty($p['persetujuan_komitmen']) ? now()->subDays(2) : null,
                        'batas_waktu_review' => $deadline,
                    ]
                );
            }

            // Monev Lapangan PkM
            if (! empty($p['has_monev'])) {
                ProposalMonev::updateOrCreate(
                    ['proposal_id' => $proposal->id],
                    [
                        'user_id' => $dosen->id,
                        'capaian_penelitian' => '80%',
                        'publikasi_ilmiah' => 'Publikasi Media Masa Selesai',
                        'pemakalah_ilmiah' => 'Draf Seminar Pengabdian',
                        'hki' => 'Modul Panduan Terdaftar Hak Cipta',
                        'teknologi_tepat_guna' => 'TTG Telah Diterapkan di Mitra',
                        'produk_purwarupa' => 'Bahan Praktik Mitra Lengkap',
                        'buku_ajar' => 'Buku Petunjuk Lapangan',
                        'kegiatan_terlaksana' => 'Pelatihan tatap muka dan pendampingan teknis kepada mitra berlangsung lancar.',
                        'kesesuaian_waktu' => 'Sesuai dengan timeline jadwal pengabdian masyarakat.',
                        'kesesuaian_metode' => 'Metode partisipatif aktif dan simulasi praktik terlaksana.',
                        'kesesuaian_personalia' => 'Taruna pendamping dan dosen aktif memfasilitasi kelompok binaan.',
                        'kesesuaian_anggaran' => 'Pengeluaran bahan praktik dan konsumsi mitra transparan.',
                        'kesesuaian_sarpras' => 'Peralatan pendukung berfungsi baik di lokasi kegiatan.',
                        'kesesuaian_target' => 'Peningkatan pemahaman mitra tercapai 90%.',
                        'file_bukti_luaran' => 'monev/bukti_luaran_dummy.pdf',
                        'status_monev' => $p['monev_status'] ?? 'dalam_penilaian',
                        'total_skor_monev' => $p['monev_score'] ?? 87.00,
                        'catatan_reviewer' => $p['catatan_monev'] ?? 'Monev kemitraan berjalan sangat memuaskan.',
                        'tanggal_monev' => now()->subDays(8),
                    ]
                );
            }

            // Laporan Kegiatan & SPJ 100%
            if (! empty($p['has_final'])) {
                ProposalFinalReport::updateOrCreate(
                    ['proposal_id' => $proposal->id],
                    [
                        'user_id' => $dosen->id,
                        'file_laporan_akhir' => 'final-reports/laporan_akhir_dummy.pdf',
                        'file_revisi_laporan' => 'final-reports/revisi_laporan_dummy.pdf',
                        'ringkasan_hasil' => 'Kegiatan pengabdian masyarakat telah selesai dilaksanakan dan menghasilkan peningkatan keterampilan teknis mitra secara berkelanjutan.',
                        'perubahan_anggota' => 'Tidak ada perubahan susunan tim pengabdi.',
                        'total_realisasi_anggaran' => $p['total_anggaran'],
                        'file_bukti_spj' => 'final-reports/bukti_spj_dummy.pdf',
                        'capaian_luaran' => [
                            'jurnal' => ['nama_jurnal' => 'Jurnal Pengabdian Masyarakat Vokasi', 'doi_url' => 'https://doi.org/10.1234/pkm.2026.002'],
                            'produk' => ['spesifikasi' => 'Teknologi Tepat Guna Rekayasa Pengujian Kendaraan Rakyat', 'link_dokumentasi' => 'https://pktj.ac.id/pkm/ttg-2026'],
                        ],
                        'status_laporan' => $p['final_status'] ?? 'diterima',
                        'total_skor_laporan' => $p['final_score'] ?? 92.00,
                        'catatan_reviewer' => $p['catatan_final'] ?? 'Luaran kegiatan kemitraan tuntas dan dokumentasi pertanggungjawaban lengkap.',
                        'tanggal_penyerahan' => now()->subDays(4),
                    ]
                );

                // Sinkronkan ke direktori publik jika tuntas diarsipkan
                if ($proposal->status === 'archive') {
                    $proposal->syncWithCommunityService();
                    $proposal->syncWithCommunityServiceOutputs();
                    $proposal->syncWithCollaboration();
                }
            }
        }
    }

    /**
     * Membantu pembentukan tim anggota dan rincian belanja anggaran.
     */
    private function seedMembersAndBudgets(Proposal $proposal, User $ketua, $allLecturers): void
    {
        // 1. Anggota Tim (Dosen Anggota, Dosen Eksternal, dan Taruna)
        $memberDosen = $allLecturers->where('id', '!=', $ketua->id)->first() ?? $ketua;

        ProposalMember::updateOrCreate(
            [
                'proposal_id' => $proposal->id,
                'nidn_nim' => $ketua->nidn_nip ?? '0612345678',
            ],
            [
                'user_id' => $ketua->id,
                'nama' => $ketua->name,
                'peran' => 'Ketua Pengusul',
                'kategori_anggota' => 'Dosen Internal',
                'asal_instansi' => 'Politeknik Keselamatan Transportasi Jalan',
                'negara' => 'Indonesia',
                'tugas' => 'Mengkoordinasikan perancangan metodologi, pelaksanaan lapangan, dan pelaporan akhir.',
            ]
        );

        ProposalMember::updateOrCreate(
            [
                'proposal_id' => $proposal->id,
                'nidn_nim' => $memberDosen->nidn_nip ?? '0687654321',
            ],
            [
                'user_id' => $memberDosen->id,
                'nama' => $memberDosen->name,
                'peran' => 'Anggota Peneliti',
                'kategori_anggota' => 'Dosen Internal',
                'asal_instansi' => 'Politeknik Keselamatan Transportasi Jalan',
                'negara' => 'Indonesia',
                'tugas' => 'Membantu pengujian instrumen laboratorium dan analisis data statistik.',
            ]
        );

        ProposalMember::updateOrCreate(
            [
                'proposal_id' => $proposal->id,
                'nidn_nim' => '22.01.045',
            ],
            [
                'user_id' => null,
                'nama' => 'Taruna Pratama Arya Wicaksana',
                'peran' => 'Anggota Taruna/Mahasiswa',
                'kategori_anggota' => 'Taruna/Mahasiswa',
                'asal_instansi' => 'Politeknik Keselamatan Transportasi Jalan',
                'negara' => 'Indonesia',
                'tugas' => 'Mendukung survei pencatatan data lapangan dan kompilasi data primer.',
            ]
        );

        // 2. Rincian Anggaran (4 Kategori Belanja Sesuai Enum Schema)
        $total = (float) $proposal->total_anggaran;
        $honor = $total * 0.30;
        $bahan = $total * 0.35;
        $perjalanan = $total * 0.20;
        $sewa = $total * 0.15;

        ProposalBudget::updateOrCreate(
            ['proposal_id' => $proposal->id, 'kategori_belanja' => 'honorarium'],
            [
                'uraian' => 'Honorarium Pelaksana Kegiatan dan Pembantu Lapangan',
                'volume' => 1,
                'satuan' => 'Paket',
                'harga_satuan' => $honor,
                'total_harga' => $honor,
            ]
        );

        ProposalBudget::updateOrCreate(
            ['proposal_id' => $proposal->id, 'kategori_belanja' => 'bahan_habis_pakai'],
            [
                'uraian' => 'Bahan Habis Pakai Laboratorium, Komponen Sensor, dan Kuisioner Cetak',
                'volume' => 1,
                'satuan' => 'Paket',
                'harga_satuan' => $bahan,
                'total_harga' => $bahan,
            ]
        );

        ProposalBudget::updateOrCreate(
            ['proposal_id' => $proposal->id, 'kategori_belanja' => 'perjalanan_lapangan'],
            [
                'uraian' => 'Transportasi Lapangan, Akomodasi Tim, dan Pengambilan Sampel',
                'volume' => 1,
                'satuan' => 'Paket',
                'harga_satuan' => $perjalanan,
                'total_harga' => $perjalanan,
            ]
        );

        ProposalBudget::updateOrCreate(
            ['proposal_id' => $proposal->id, 'kategori_belanja' => 'sewa_alat'],
            [
                'uraian' => 'Sewa Peralatan Uji Khusus dan Instrumen Pengukuran',
                'volume' => 1,
                'satuan' => 'Paket',
                'harga_satuan' => $sewa,
                'total_harga' => $sewa,
            ]
        );
    }
}
