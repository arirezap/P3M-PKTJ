<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_page_renders_with_nama_pengguna_and_kata_sandi(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Nama Pengguna');
        $response->assertSee('Kata Sandi');
        $response->assertSee('Masuk ke SIM P3M');
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $response = $this->post(route('login.post'), [
            'login' => 'admin@pktj.ac.id',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->assertEquals('admin', auth()->user()->role);
    }

    public function test_admin_can_login_using_nidn_nip(): void
    {
        $admin = User::where('role', 'admin')->first();
        $admin->update(['nidn_nip' => '198001012005011001']);

        $response = $this->post(route('login.post'), [
            'login' => '198001012005011001',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->assertEquals('admin', auth()->user()->role);
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        // 1. Pengguna Tamu (Guest)
        $guestResponse = $this->get(route('admin.dashboard'));
        $guestResponse->assertRedirect(route('login'));

        // 2. Pengguna Dosen
        $dosen = User::where('role', 'dosen')->first();
        $dosenResponse = $this->actingAs($dosen)->get(route('admin.dashboard'));
        $dosenResponse->assertRedirect(route('dosen.dashboard'));

        // 3. Pengguna Reviewer
        $reviewer = User::where('role', 'reviewer')->first();
        $reviewerResponse = $this->actingAs($reviewer)->get(route('admin.dashboard'));
        $reviewerResponse->assertRedirect(route('reviewer.dashboard'));
    }

    public function test_admin_dashboard_home_renders_three_main_submenus_and_pipeline(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);

        // Memeriksa keberadaan 3 Sub-Menu Utama sesuai dokumen Excel
        $response->assertSee('Pilihan Modul Kerja Utama');
        $response->assertSee('Sub-Menu 1');
        $response->assertSee('Penelitian');
        $response->assertSee('Akses Modul Penelitian');

        $response->assertSee('Sub-Menu 2');
        $response->assertSee('Pengabdian kepada Masyarakat');
        $response->assertSee('Akses Modul Pengabdian');

        $response->assertSee('Sub-Menu 3');
        $response->assertSee('Pengaturan');
        $response->assertSee('Kelola Pengguna & Peran', false);
        $response->assertSee('Pengaturan Konten Portal');

        // Memeriksa keberadaan Pipeline Tahapan (Submission s.d. Archive)
        $response->assertSee('Pipeline Tahapan Kegiatan (Submission s.d. Archive)');
        $response->assertSee('Submission Masuk');
        $response->assertSee('Seleksi Berkas');
        $response->assertSee('Dalam Penilaian');
        $response->assertSee('Perbaikan Revisi');
        $response->assertSee('Didanai / Lolos');
        $response->assertSee('Pelaksanaan');
        $response->assertSee('Arsip Selesai');
    }

    public function test_admin_can_access_penelitian_module_and_filters(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get(route('admin.penelitian.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen Usulan & Progres Kegiatan Penelitian', false);
        $response->assertSee('Daftar Proposal dan Laporan Masuk');
        $response->assertSee('Belum Ditugaskan');
        $response->assertSee('Sedang Ditugaskan');
        $response->assertSee('Arsip Selesai');
        $response->assertSee('Program Studi');
        $response->assertSee('D4 RSTJ');
        $response->assertSee('D4 TRO');
        $response->assertSee('D3 TO');

        // Memeriksa keberadaan bar visual Pipeline 7 Tahapan Siklus Penelitian
        $response->assertSee('Pipeline Tahapan Siklus Penelitian');
        $response->assertSee('1. Submission');
        $response->assertSee('2. Verifikasi');
        $response->assertSee('3. Penilaian');
        $response->assertSee('4. Revisi');
        $response->assertSee('5. Didanai');
        $response->assertSee('6. Pelaksanaan');
        $response->assertSee('7. Arsip');

        // Memeriksa pemenuhan Tiga Jenis File (Proposal Penelitian, Monev, Laporan Kegiatan)
        $response->assertSee('Tiga Jenis Berkas');
        $response->assertSee('1. Proposal');
        $response->assertSee('2. Monev');
        $response->assertSee('3. Laporan Kegiatan');
        $response->assertSee('Kelengkapan Berkas');
    }

    public function test_admin_can_filter_penelitian_by_file_types(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dosen = User::where('role', 'dosen')->first();
        $prodi = Prodi::first();

        // 1. Usulan dengan proposal
        $p1 = Proposal::create([
            'kode_usulan' => 'LIT-FIL-001',
            'jenis' => 'penelitian',
            'judul' => 'Penelitian Khusus Pengujian Proposal Saja',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian DIPA',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 20000000,
            'status' => 'diajukan',
            'file_proposal' => 'proposals/dummy_lit_fil_001.pdf',
        ]);

        $resProposal = $this->actingAs($admin)->get(route('admin.penelitian.index', ['berkas' => 'proposal']));
        $resProposal->assertStatus(200);
        $resProposal->assertSee('Penelitian Khusus Pengujian Proposal Saja');

        // Filter monev
        $resMonev = $this->actingAs($admin)->get(route('admin.penelitian.index', ['berkas' => 'monev']));
        $resMonev->assertStatus(200);

        // Filter laporan
        $resLaporan = $this->actingAs($admin)->get(route('admin.penelitian.index', ['berkas' => 'laporan']));
        $resLaporan->assertStatus(200);
    }

    public function test_admin_can_access_pengabdian_three_files_and_pipeline(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dosen = User::where('role', 'dosen')->first();
        $prodi = Prodi::first();

        // Usulan pengabdian agar baris tabel ter-render
        Proposal::create([
            'kode_usulan' => 'PKM-TEST-001',
            'jenis' => 'pengabdian',
            'judul' => 'Pengabdian Penerapan Rambu Keselamatan di Sekolah',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Desa Binaan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 15000000,
            'status' => 'diajukan',
            'file_proposal' => 'proposals/dummy_pkm_test_001.pdf',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pengabdian.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen Usulan & Progres Pengabdian kepada Masyarakat (PkM)', false);
        $response->assertSee('Daftar Proposal dan Laporan Masuk');
        $response->assertSee('Belum Ditugaskan');
        $response->assertSee('Sedang Ditugaskan');
        $response->assertSee('Arsip Selesai');
        $response->assertSee('Program Studi');
        $response->assertSee('D4 RSTJ');
        $response->assertSee('D4 TRO');
        $response->assertSee('D3 TO');

        // Memeriksa keberadaan bar visual Pipeline 7 Tahapan Siklus Pengabdian Masyarakat
        $response->assertSee('Pipeline Tahapan Siklus Pengabdian Masyarakat');
        $response->assertSee('1. Submission');
        $response->assertSee('2. Verifikasi');
        $response->assertSee('3. Penilaian');
        $response->assertSee('4. Revisi');
        $response->assertSee('5. Didanai');
        $response->assertSee('6. Pelaksanaan');
        $response->assertSee('7. Arsip');

        // Memeriksa pemenuhan Tiga Jenis File (Proposal Pengabdian, Monev, Laporan Kegiatan)
        $response->assertSee('Tiga Jenis Berkas');
        $response->assertSee('1. Proposal');
        $response->assertSee('2. Monev');
        $response->assertSee('3. Laporan Kegiatan');
        $response->assertSee('Kelengkapan Berkas');
    }

    public function test_admin_can_filter_pengabdian_by_file_types(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dosen = User::where('role', 'dosen')->first();
        $prodi = Prodi::first();

        // 1. Usulan Pengabdian dengan proposal
        $p1 = Proposal::create([
            'kode_usulan' => 'PKM-FIL-001',
            'jenis' => 'pengabdian',
            'judul' => 'Pengabdian Khusus Pengujian Proposal Saja',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Desa Binaan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 15000000,
            'status' => 'diajukan',
            'file_proposal' => 'proposals/dummy_pkm_fil_001.pdf',
        ]);

        $resProposal = $this->actingAs($admin)->get(route('admin.pengabdian.index', ['berkas' => 'proposal']));
        $resProposal->assertStatus(200);
        $resProposal->assertSee('Pengabdian Khusus Pengujian Proposal Saja');

        // Filter monev
        $resMonev = $this->actingAs($admin)->get(route('admin.pengabdian.index', ['berkas' => 'monev']));
        $resMonev->assertStatus(200);

        // Filter laporan
        $resLaporan = $this->actingAs($admin)->get(route('admin.pengabdian.index', ['berkas' => 'laporan']));
        $resLaporan->assertStatus(200);
    }

    public function test_admin_can_filter_penelitian_and_pengabdian_by_four_main_tabs(): void
    {
        $admin = User::where('role', 'admin')->first();

        // 1. Tab Belum Ditugaskan (Sub Menu: Penugasan)
        $resBelum = $this->actingAs($admin)->get(route('admin.penelitian.index', ['tab' => 'belum_ditugaskan']));
        $resBelum->assertStatus(200);
        $resBelum->assertSee('Belum Ditugaskan');
        $resBelum->assertSee('Penugasan');
        $resBelum->assertSee('Antrean Usulan Belum Ditugaskan (Sub Menu Penugasan)');

        // 2. Tab Sedang Ditugaskan
        $resSedang = $this->actingAs($admin)->get(route('admin.penelitian.index', ['tab' => 'sedang_ditugaskan']));
        $resSedang->assertStatus(200);
        $resSedang->assertSee('Sedang Ditugaskan');

        // 3. Tab Arsip
        $resArsip = $this->actingAs($admin)->get(route('admin.penelitian.index', ['tab' => 'arsip']));
        $resArsip->assertStatus(200);
        $resArsip->assertSee('Arsip Selesai');

        // 4. Pengabdian Tabs
        $resPkm = $this->actingAs($admin)->get(route('admin.pengabdian.index', ['tab' => 'belum_ditugaskan']));
        $resPkm->assertStatus(200);
        $resPkm->assertSee('Belum Ditugaskan');
    }

    public function test_admin_can_view_assignment_modal_and_file_direction_to_reviewer(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get(route('admin.penelitian.index', ['tab' => 'belum_ditugaskan']));

        $response->assertStatus(200);
        // Memeriksa dialog alur 2 langkah penugasan dan penunjukan berkas
        $response->assertSee('Pratinjau Usulan & Kesiapan Berkas', false);
        $response->assertSee('Lakukan Penugasan Reviewer');
        $response->assertSee('Penugasan Reviewer Usulan Penelitian');
        $response->assertSee('Penunjukan Berkas ke Reviewer');
        $response->assertSee('Batas Waktu Penilaian (Review Deadline)');
        $response->assertSee('1. Proposal Penelitian');
        $response->assertSee('2. Monev');
        $response->assertSee('3. Laporan Kegiatan');
    }

    public function test_admin_can_view_pengabdian_assignment_modal_and_file_direction_to_reviewer(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dosen = User::where('role', 'dosen')->first();
        $prodi = Prodi::first();

        // Buat usulan PKM yang belum ditugaskan
        $pkmWait = Proposal::create([
            'kode_usulan' => 'PKM-WAIT-001',
            'jenis' => 'pengabdian',
            'judul' => 'Pelatihan Keselamatan Pengemudi Angkutan Desa',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Desa Binaan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 15000000,
            'status' => 'diajukan',
            'file_proposal' => 'proposals/dummy_pkm_wait.pdf',
        ]);
        $pkmWait->created_at = now()->subDays(4);
        $pkmWait->save();

        $response = $this->actingAs($admin)->get(route('admin.pengabdian.index', ['tab' => 'belum_ditugaskan']));

        $response->assertStatus(200);
        $response->assertSee('Antrean Usulan Belum Ditugaskan (Sub Menu Penugasan)');
        $response->assertSee('Pelatihan Keselamatan Pengemudi Angkutan Desa');
        $response->assertSee('Menunggu 4 hari di antrean');
        $response->assertSee('Pratinjau Usulan & Kesiapan Berkas PkM', false);
        $response->assertSee('Lakukan Penugasan Reviewer');
        $response->assertSee('Penugasan Reviewer Usulan Pengabdian kepada Masyarakat');
        $response->assertSee('Penunjukan Berkas ke Reviewer');
        $response->assertSee('Batas Waktu Penilaian (Review Deadline)');
        $response->assertSee('1. Proposal Pengabdian');
        $response->assertSee('2. Monev');
        $response->assertSee('3. Laporan Kegiatan');
    }

    public function test_admin_can_assign_reviewer_to_research_proposal(): void
    {
        $admin = User::where('role', 'admin')->first();
        $reviewer = User::where('role', 'reviewer')->first();
        $prodi = Prodi::first();
        $dosen = User::where('role', 'dosen')->first();

        $proposal = Proposal::create([
            'kode_usulan' => 'LIT-TEST-001',
            'jenis' => 'penelitian',
            'judul' => 'Riset Evaluasi Geometrik Simpang Pantura Tegal',
            'abstrak' => 'Abstrak riset keselamatan.',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian DIPA',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 35000000,
            'status' => 'diajukan',
        ]);

        $deadline = now()->addDays(14)->toDateString();
        $response = $this->actingAs($admin)->post(route('admin.penelitian.assign-reviewer', $proposal), [
            'reviewer_id' => $reviewer->id,
            'batas_waktu_review' => $deadline,
            'catatan_admin' => 'Mohon evaluasi ketepatan metodologi dan kelayakan anggaran.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('sedang_direview', $proposal->fresh()->status);
        $this->assertEquals('Mohon evaluasi ketepatan metodologi dan kelayakan anggaran.', $proposal->fresh()->catatan_admin);

        $review = ProposalReview::where('proposal_id', $proposal->id)
            ->where('reviewer_id', $reviewer->id)
            ->first();
        $this->assertNotNull($review);
        $this->assertEquals($deadline, $review->batas_waktu_review->format('Y-m-d'));
    }

    public function test_admin_can_view_sedang_ditugaskan_tab_with_file_stage_monitoring(): void
    {
        $admin = User::where('role', 'admin')->first();
        $reviewer = User::where('role', 'reviewer')->first();
        $prodi = Prodi::first();
        $dosen = User::where('role', 'dosen')->first();

        $proposal = Proposal::create([
            'kode_usulan' => 'LIT-MONITOR-001',
            'jenis' => 'penelitian',
            'judul' => 'Riset Evaluasi Algoritma Lampu Lalu Lintas Cerdas Kota Tegal',
            'abstrak' => 'Abstrak riset pemantauan berkas.',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 40000000,
            'status' => 'sedang_direview',
        ]);

        $deadline = now()->addDays(7)->toDateString();
        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $reviewer->id,
            'status_review' => 'proses_review',
            'persetujuan_komitmen' => true,
            'disetujui_review_at' => now(),
            'batas_waktu_review' => $deadline,
            'total_skor' => 84.50,
            'catatan_reviewer' => 'Metodologi penelitian telah sesuai panduan, lanjutkan.',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.penelitian.index', ['tab' => 'sedang_ditugaskan']));

        $response->assertStatus(200);
        $response->assertSee('Sedang Ditugaskan');
        $response->assertSee('Pemantauan Berkas');
        $response->assertSee('Riset Evaluasi Algoritma Lampu Lalu Lintas Cerdas Kota Tegal');
        $response->assertSee('Pantau Tahapan Berkas');
        $response->assertSee('Setuju Menilai');
        $response->assertSee('Sisa 7 hari');
        $response->assertSee('Pemantauan Tahapan Berkas & Progres Reviewer', false);
        $response->assertSee('1. Berkas Proposal Penelitian');
        $response->assertSee('2. Berkas Monev (Laporan Kemajuan)');
        $response->assertSee('3. Berkas Laporan Kegiatan (Laporan Akhir & SPJ)', false);
    }

    public function test_admin_can_view_pengabdian_sedang_ditugaskan_tab_with_file_stage_monitoring(): void
    {
        $admin = User::where('role', 'admin')->first();
        $reviewer = User::where('role', 'reviewer')->first();
        $prodi = Prodi::first();
        $dosen = User::where('role', 'dosen')->first();

        $proposal = Proposal::create([
            'kode_usulan' => 'PKM-MONITOR-001',
            'jenis' => 'pengabdian',
            'judul' => 'Pendampingan Standar Emisi dan Uji Kelayakan Kendaraan Bengkel Mitra',
            'abstrak' => 'Abstrak pengabdian pemantauan tahapan berkas.',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Kemitraan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 25000000,
            'status' => 'sedang_direview',
            'file_proposal' => 'proposals/dummy_pkm_monitor.pdf',
        ]);

        $deadline = now()->addDays(7)->toDateString();
        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $reviewer->id,
            'status_review' => 'proses_review',
            'persetujuan_komitmen' => true,
            'disetujui_review_at' => now(),
            'batas_waktu_review' => $deadline,
            'total_skor' => 88.00,
            'catatan_reviewer' => 'Program kemitraan bengkel rakyat sangat aplikatif dan layak didanai.',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pengabdian.index', ['tab' => 'sedang_ditugaskan']));

        $response->assertStatus(200);
        $response->assertSee('Sedang Ditugaskan');
        $response->assertSee('Pemantauan Berkas');
        $response->assertSee('Daftar Berkas PKM Sedang Ditugaskan (Pemantauan Berkas)');
        $response->assertSee('Pendampingan Standar Emisi dan Uji Kelayakan Kendaraan Bengkel Mitra');
        $response->assertSee('Pantau Tahapan Berkas');
        $response->assertSee('Telah Setuju Menilai');
        $response->assertSee('Sisa 7 hari');
        $response->assertSee('Pemantauan Tahapan Berkas & Progres Reviewer', false);
        $response->assertSee('1. Berkas Proposal Pengabdian');
        $response->assertSee('2. Berkas Monev (Laporan Kemajuan)');
        $response->assertSee('3. Berkas Laporan Kegiatan (Laporan Akhir & SPJ)', false);
    }

    public function test_admin_can_update_status_and_archive_research_proposal(): void
    {
        $admin = User::where('role', 'admin')->first();
        $prodi = Prodi::first();
        $dosen = User::where('role', 'dosen')->first();

        $proposal = Proposal::create([
            'kode_usulan' => 'LIT-TEST-002',
            'jenis' => 'penelitian',
            'judul' => 'Pengujian Durabilitas Rangka Kendaraan Listrik Taruna',
            'abstrak' => 'Abstrak uji ketahanan.',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 45000000,
            'status' => 'diterima',
        ]);

        // 1. Update status ke Pelaksanaan
        $updateResponse = $this->actingAs($admin)->patch(route('admin.penelitian.update-status', $proposal), [
            'status' => 'pelaksanaan',
            'catatan_admin' => 'Pelaksanaan lapangan dan monev tengah semester.',
        ]);
        $updateResponse->assertRedirect();
        $this->assertEquals('pelaksanaan', $proposal->fresh()->status);

        // 2. Arsipkan Kegiatan (Archive)
        $archiveResponse = $this->actingAs($admin)->post(route('admin.penelitian.archive', $proposal), [
            'catatan_admin' => 'Laporan akhir selesai dan seluruh luaran tervalidasi.',
        ]);
        $archiveResponse->assertRedirect();
        $this->assertEquals('archive', $proposal->fresh()->status);
        $this->assertTrue($proposal->fresh()->isArchived());
    }

    public function test_admin_can_access_pengabdian_module_and_assign_reviewer(): void
    {
        $admin = User::where('role', 'admin')->first();
        $reviewer = User::where('role', 'reviewer')->first();
        $prodi = Prodi::first();
        $dosen = User::where('role', 'dosen')->first();

        $proposal = Proposal::create([
            'kode_usulan' => 'PKM-TEST-001',
            'jenis' => 'pengabdian',
            'judul' => 'Pendampingan Standar Keselamatan Bengkel Motor Pantura',
            'abstrak' => 'Abstrak pengabdian keselamatan berkendara.',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Masyarakat',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 25000000,
            'status' => 'diajukan',
        ]);

        // 1. Akses halaman PkM
        $indexResponse = $this->actingAs($admin)->get(route('admin.pengabdian.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Pendampingan Standar Keselamatan Bengkel Motor Pantura');

        // 2. Penugasan reviewer PkM
        $deadline = now()->addDays(14)->toDateString();
        $assignResponse = $this->actingAs($admin)->post(route('admin.pengabdian.assign-reviewer', $proposal), [
            'reviewer_id' => $reviewer->id,
            'batas_waktu_review' => $deadline,
            'catatan_admin' => 'Perhatikan aspek kemitraan masyarakat desa binaan.',
        ]);
        $assignResponse->assertRedirect();
        $this->assertEquals('sedang_direview', $proposal->fresh()->status);
        $this->assertEquals('Perhatikan aspek kemitraan masyarakat desa binaan.', $proposal->fresh()->catatan_admin);
        $review = ProposalReview::where('proposal_id', $proposal->id)->first();
        $this->assertEquals($deadline, $review->batas_waktu_review->format('Y-m-d'));

        // 3. Arsipkan PkM
        $archiveResponse = $this->actingAs($admin)->post(route('admin.pengabdian.archive', $proposal));
        $archiveResponse->assertRedirect();
        $this->assertEquals('archive', $proposal->fresh()->status);
    }

    public function test_admin_can_view_and_print_formal_recapitulation_sheet(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dosen = User::where('role', 'dosen')->first();
        $prodi = Prodi::first();

        // 1. Usulan Penelitian
        $penelitian = Proposal::create([
            'kode_usulan' => 'PR-PRINT-001',
            'jenis' => 'penelitian',
            'judul' => 'Riset Evaluasi Geometrik Simpang Rawan Kecelakaan',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 35000000,
            'status' => 'pelaksanaan',
        ]);

        $resPenelitian = $this->actingAs($admin)->get(route('admin.penelitian.print', $penelitian));
        $resPenelitian->assertStatus(200);
        $resPenelitian->assertSee('Lembar Rekapitulasi Capaian');
        $resPenelitian->assertSee('PR-PRINT-001');
        $resPenelitian->assertSee('Politeknik Keselamatan Transportasi Jalan');

        // 2. Usulan Pengabdian kepada Masyarakat
        $pengabdian = Proposal::create([
            'kode_usulan' => 'PKM-PRINT-001',
            'jenis' => 'pengabdian',
            'judul' => 'Pelatihan Keselamatan Pengemudi Angkutan Umum Perkotaan',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Kemitraan Masyarakat',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 20000000,
            'status' => 'archive',
        ]);

        $resPengabdian = $this->actingAs($admin)->get(route('admin.pengabdian.print', $pengabdian));
        $resPengabdian->assertStatus(200);
        $resPengabdian->assertSee('PKM-PRINT-001');
        $resPengabdian->assertSee('Pelatihan Keselamatan Pengemudi Angkutan Umum Perkotaan');
    }

    public function test_admin_can_view_archive_tab_and_restore_archived_proposal(): void
    {
        $admin = User::where('role', 'admin')->first();
        $prodi = Prodi::first();
        $dosen = User::where('role', 'dosen')->first();
        $reviewer = User::where('role', 'reviewer')->first();

        $proposal = Proposal::create([
            'kode_usulan' => 'LIT-ARCHIVE-001',
            'jenis' => 'penelitian',
            'judul' => 'Riset Evaluasi Efektivitas Marka Kejut Jalan Tol Pejagan',
            'abstrak' => 'Abstrak riset arsip selesai.',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 50000000,
            'status' => 'archive',
            'file_proposal' => 'proposals/lit_archive_001.pdf',
        ]);

        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $reviewer->id,
            'status_review' => 'selesai',
            'persetujuan_komitmen' => true,
            'total_skor' => 88.00,
            'rekomendasi' => 'Diterima Tuntas',
        ]);

        // 1. Verifikasi tampilan Tab Arsip
        $response = $this->actingAs($admin)->get(route('admin.penelitian.index', ['tab' => 'arsip']));

        $response->assertStatus(200);
        $response->assertSee('Arsip Selesai');
        $response->assertSee('Berkas Tuntas');
        $response->assertSee('Arsip Penelitian Selesai (Dokumentasi Permanen)');
        $response->assertSee('Riset Evaluasi Efektivitas Marka Kejut Jalan Tol Pejagan');
        $response->assertSee('Dokumentasi Tuntas Diarsipkan');
        $response->assertSee('Realisasi 100%');
        $response->assertSee('Dokumen Arsip Lengkap');
        $response->assertSee('Cetak Rekapitulasi');
        $response->assertSee('Buka Kembali (Reopen)');
        $response->assertSee('Dokumen Arsip Lengkap Penelitian Selesai');

        // 2. Verifikasi pemulihan (restore / reopen) kembali ke status pelaksanaan
        $restoreResponse = $this->actingAs($admin)->post(route('admin.penelitian.restore', $proposal), [
            'catatan_admin' => 'Status arsip dibuka kembali oleh admin untuk audit berkas tambahan.',
        ]);

        $restoreResponse->assertRedirect();
        $restoreResponse->assertSessionHas('success');

        $this->assertEquals('pelaksanaan', $proposal->fresh()->status);
        $this->assertEquals('Status arsip dibuka kembali oleh admin untuk audit berkas tambahan.', $proposal->fresh()->catatan_admin);
    }

    public function test_admin_can_view_pengabdian_archive_tab_and_restore_archived_proposal(): void
    {
        $admin = User::where('role', 'admin')->first();
        $prodi = Prodi::first();
        $dosen = User::where('role', 'dosen')->first();
        $reviewer = User::where('role', 'reviewer')->first();

        $proposal = Proposal::create([
            'kode_usulan' => 'PKM-ARCHIVE-001',
            'jenis' => 'pengabdian',
            'judul' => 'Pelatihan Manajemen Bengkel Ramah Lingkungan untuk Karang Taruna',
            'abstrak' => 'Abstrak pengabdian arsip selesai.',
            'prodi_id' => $prodi->id,
            'user_id' => $dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Kemitraan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 22000000,
            'status' => 'archive',
            'file_proposal' => 'proposals/pkm_archive_001.pdf',
        ]);

        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $reviewer->id,
            'status_review' => 'selesai',
            'persetujuan_komitmen' => true,
            'total_skor' => 90.00,
            'rekomendasi' => 'Diterima Tuntas',
        ]);

        // 1. Verifikasi tampilan Tab Arsip Pengabdian
        $response = $this->actingAs($admin)->get(route('admin.pengabdian.index', ['tab' => 'arsip']));

        $response->assertStatus(200);
        $response->assertSee('Arsip Selesai');
        $response->assertSee('Berkas Tuntas');
        $response->assertSee('Dokumentasi Arsip Pengabdian kepada Masyarakat Selesai');
        $response->assertSee('Pelatihan Manajemen Bengkel Ramah Lingkungan untuk Karang Taruna');
        $response->assertSee('Dokumentasi Tuntas Diarsipkan');
        $response->assertSee('Realisasi 100%');
        $response->assertSee('Dokumen Arsip Lengkap');
        $response->assertSee('Cetak Rekapitulasi');
        $response->assertSee('Buka Kembali (Reopen)');
        $response->assertSee('Dokumen Arsip Lengkap Pengabdian kepada Masyarakat Selesai');

        // 2. Verifikasi pemulihan (restore / reopen) kembali ke status pelaksanaan
        $restoreResponse = $this->actingAs($admin)->post(route('admin.pengabdian.restore', $proposal), [
            'catatan_admin' => 'Status arsip dibuka kembali oleh admin untuk audit administratif PkM.',
        ]);

        $restoreResponse->assertRedirect();
        $restoreResponse->assertSessionHas('success');

        $this->assertEquals('pelaksanaan', $proposal->fresh()->status);
        $this->assertEquals('Status arsip dibuka kembali oleh admin untuk audit administratif PkM.', $proposal->fresh()->catatan_admin);
    }

    public function test_admin_pipeline_stage_card_toggles_filter_and_clears_on_tab_switch(): void
    {
        $admin = User::where('role', 'admin')->first();

        // 1. Uji Pengabdian: Akses dengan status=pelaksanaan
        $response = $this->actingAs($admin)->get(route('admin.pengabdian.index', ['status' => 'pelaksanaan', 'tab' => 'masuk']));
        $response->assertOk();
        $response->assertSee('Pipeline Tahapan Siklus Pengabdian Masyarakat');
        $response->assertSee('Hapus Filter Tahapan');
        $response->assertSee('Batal ✕');

        // Pastikan link pada kartu yang aktif mengarah ke URL toggle-off (tanpa parameter status)
        $toggleOffUrl = route('admin.pengabdian.index', ['tab' => 'masuk']);
        $response->assertSee($toggleOffUrl, false);

        // Pastikan link tab Meja Kerja tidak membawa status=pelaksanaan
        $belumDitugaskanUrl = route('admin.pengabdian.index', ['tab' => 'belum_ditugaskan']);
        $response->assertSee($belumDitugaskanUrl, false);

        // 2. Uji Penelitian: Akses dengan status=sedang_direview
        $resPenelitian = $this->actingAs($admin)->get(route('admin.penelitian.index', ['status' => 'sedang_direview', 'tab' => 'masuk']));
        $resPenelitian->assertOk();
        $resPenelitian->assertSee('Pipeline Tahapan Siklus Penelitian');
        $resPenelitian->assertSee('Hapus Filter Tahapan');
        $resPenelitian->assertSee('Batal ✕');

        $penelitianToggleOffUrl = route('admin.penelitian.index', ['tab' => 'masuk']);
        $resPenelitian->assertSee($penelitianToggleOffUrl, false);
    }
}
