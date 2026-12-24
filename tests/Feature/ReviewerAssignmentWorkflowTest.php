<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMember;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewerAssignmentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected Prodi $prodiRstj;

    protected Prodi $prodiTro;

    protected User $admin;

    protected User $ketuaMultiRole;

    protected User $anggotaMultiRole;

    protected User $anggotaByNidn;

    protected User $reviewerIndependenA;

    protected User $reviewerIndependenB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodiRstj = Prodi::create([
            'kode_prodi' => 'RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
            'status_aktif' => true,
        ]);

        $this->prodiTro = Prodi::create([
            'kode_prodi' => 'TRO',
            'nama_prodi' => 'Teknologi Rekayasa Otomotif',
            'jenjang' => 'D4',
            'status_aktif' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Admin P3M PKTJ',
            'email' => 'admin.p3m@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'roles' => ['admin'],
            'status_aktif' => true,
        ]);

        $this->ketuaMultiRole = User::create([
            'name' => 'Dr. Ir. Rahmat Hidayat, M.T.',
            'email' => 'rahmat@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti', 'reviewer'],
            'nidn_nip' => '0610018001',
            'prodi_id' => $this->prodiRstj->id,
            'status_aktif' => true,
        ]);

        $this->anggotaMultiRole = User::create([
            'name' => 'Dewi Lestari, M.Sc.',
            'email' => 'dewi@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti', 'reviewer'],
            'nidn_nip' => '0610028502',
            'prodi_id' => $this->prodiRstj->id,
            'status_aktif' => true,
        ]);

        $this->anggotaByNidn = User::create([
            'name' => 'Agus Pramono, M.T.',
            'email' => 'agus.pramono@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'roles' => ['peneliti', 'reviewer'],
            'nidn_nip' => '0610038803',
            'prodi_id' => $this->prodiTro->id,
            'status_aktif' => true,
        ]);

        $this->reviewerIndependenA = User::create([
            'name' => 'Prof. Dr. Santoso Wibowo, M.T.',
            'email' => 'santoso.penilai@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'roles' => ['reviewer'],
            'nidn_nip' => '0601017001',
            'prodi_id' => $this->prodiTro->id,
            'status_aktif' => true,
        ]);

        $this->reviewerIndependenB = User::create([
            'name' => 'Dr. Nurul Huda, M.Eng.',
            'email' => 'nurul.penilai@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'roles' => ['reviewer'],
            'nidn_nip' => '0602027202',
            'prodi_id' => $this->prodiRstj->id,
            'status_aktif' => true,
        ]);
    }

    protected function createProposal(string $jenis = 'penelitian', array $overrides = []): Proposal
    {
        return Proposal::create(array_merge([
            'kode_usulan' => ($jenis === 'pengabdian' ? 'PKM' : 'PR').'-2026-RSTJ-'.random_int(100, 999),
            'jenis' => $jenis,
            'judul' => $jenis === 'pengabdian'
                ? 'Pendampingan Keselamatan Berkendara Angkutan Umum Tegal'
                : 'Evaluasi Kinerja Simpang Bersinyal Koridor Pantura Tegal',
            'abstrak' => 'Ringkasan kegiatan akademik P3M PKTJ.',
            'prodi_id' => $this->prodiRstj->id,
            'user_id' => $this->ketuaMultiRole->id,
            'tahun_anggaran' => 2026,
            'skema' => $jenis === 'pengabdian'
                ? 'Pengabdian Kemitraan Masyarakat (PKM)'
                : 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 25000000,
            'status' => 'diajukan',
        ], $overrides));
    }

    protected function createMonev(Proposal $proposal, string $status = 'terkirim'): ProposalMonev
    {
        return ProposalMonev::create([
            'proposal_id' => $proposal->id,
            'user_id' => $proposal->user_id,
            'capaian_penelitian' => '75%',
            'publikasi_ilmiah' => 'under_review',
            'pemakalah_ilmiah' => 'terdaftar',
            'hki' => 'pendaftaran_djki',
            'teknologi_tepat_guna' => 'uji_lapangan',
            'produk_purwarupa' => 'prototipe_teruji',
            'buku_ajar' => 'draf_naskah',
            'kegiatan_terlaksana' => 'Uji coba lapangan telah selesai.',
            'kesesuaian_waktu' => 'Sesuai jadwal.',
            'kesesuaian_metode' => 'Sesuai usulan.',
            'kesesuaian_personalia' => 'Seluruh anggota aktif.',
            'kesesuaian_anggaran' => 'Serapan anggaran sesuai rencana.',
            'kesesuaian_sarpras' => 'Sarana laboratorium memadai.',
            'kesesuaian_target' => 'Target luaran tercapai.',
            'status_monev' => $status,
            'tanggal_monev' => now(),
        ]);
    }

    public function test_admin_cannot_assign_ketua_or_team_members_as_reviewer(): void
    {
        $proposalPenelitian = $this->createProposal('penelitian');
        $proposalPengabdian = $this->createProposal('pengabdian');

        // Anggota tertaut lewat user_id
        ProposalMember::create([
            'proposal_id' => $proposalPenelitian->id,
            'user_id' => $this->anggotaMultiRole->id,
            'nama' => $this->anggotaMultiRole->name,
            'peran' => 'dosen_anggota',
            'nidn_nim' => $this->anggotaMultiRole->nidn_nip,
        ]);

        // Anggota tanpa user_id tetapi NIDN cocok dengan akun penilai
        ProposalMember::create([
            'proposal_id' => $proposalPenelitian->id,
            'user_id' => null,
            'nama' => $this->anggotaByNidn->name,
            'peran' => 'dosen_anggota',
            'nidn_nim' => $this->anggotaByNidn->nidn_nip,
        ]);

        // 1. Ketua ditolak pada jalur Penelitian
        $resKetuaLit = $this->actingAs($this->admin)
            ->post(route('admin.penelitian.assign-reviewer', $proposalPenelitian), [
                'reviewer_id' => $this->ketuaMultiRole->id,
            ]);
        $resKetuaLit->assertRedirect();
        $resKetuaLit->assertSessionHas('error');
        $resKetuaLit->assertSessionHasErrors('reviewer_id');

        // 2. Anggota (user_id) ditolak pada jalur Penelitian
        $resAnggotaLit = $this->actingAs($this->admin)
            ->post(route('admin.penelitian.assign-reviewer', $proposalPenelitian), [
                'reviewer_id' => $this->anggotaMultiRole->id,
            ]);
        $resAnggotaLit->assertRedirect();
        $resAnggotaLit->assertSessionHasErrors('reviewer_id');

        // 3. Anggota (cocok NIDN) ditolak pada jalur Penelitian
        $resAnggotaNidn = $this->actingAs($this->admin)
            ->post(route('admin.penelitian.assign-reviewer', $proposalPenelitian), [
                'reviewer_id' => $this->anggotaByNidn->id,
            ]);
        $resAnggotaNidn->assertRedirect();
        $resAnggotaNidn->assertSessionHasErrors('reviewer_id');

        // 4. Ketua ditolak pada jalur Pengabdian & Manajemen Usulan umum
        $this->actingAs($this->admin)
            ->post(route('admin.pengabdian.assign-reviewer', $proposalPengabdian), [
                'reviewer_id' => $this->ketuaMultiRole->id,
            ])
            ->assertSessionHasErrors('reviewer_id');

        $this->actingAs($this->admin)
            ->post(route('admin.proposals.assign-reviewer', $proposalPenelitian), [
                'reviewer_id' => $this->ketuaMultiRole->id,
            ])
            ->assertSessionHasErrors('reviewer_id');

        $this->assertDatabaseCount('proposal_reviews', 0);
        $this->assertEquals('diajukan', $proposalPenelitian->fresh()->status);
    }

    public function test_admin_pages_mark_conflicting_reviewers_as_disabled_team_members(): void
    {
        $proposal = $this->createProposal('penelitian');
        ProposalMember::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->anggotaMultiRole->id,
            'nama' => $this->anggotaMultiRole->name,
            'peran' => 'dosen_anggota',
            'nidn_nim' => $this->anggotaMultiRole->nidn_nip,
        ]);

        // Halaman Manajemen Usulan (server-rendered disabled option)
        $resProposals = $this->actingAs($this->admin)->get(route('admin.proposals.index'));
        $resProposals->assertStatus(200);
        $resProposals->assertSee('(Anggota Tim Usulan)');

        // Halaman Penelitian (Alpine payload conflicting_reviewer_ids + label)
        $resPenelitian = $this->actingAs($this->admin)->get(route('admin.penelitian.index'));
        $resPenelitian->assertStatus(200);
        $resPenelitian->assertSee('(Anggota Tim Usulan)');
        $resPenelitian->assertSee('Tahap Penugasan Penilaian');

        // Halaman Pengabdian (inline select & modal)
        $pkm = $this->createProposal('pengabdian');
        $resPengabdian = $this->actingAs($this->admin)->get(route('admin.pengabdian.index'));
        $resPengabdian->assertStatus(200);
        $resPengabdian->assertSee('(Anggota Tim Usulan)');
        $resPengabdian->assertSee($pkm->kode_usulan);
    }

    public function test_staged_assignment_keeps_history_across_proposal_monev_and_final_report(): void
    {
        $proposal = $this->createProposal('penelitian');

        // 1. Tahap Monev ditolak sebelum Monev dikirim
        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.assign-reviewer', $proposal), [
                'reviewer_id' => $this->reviewerIndependenA->id,
                'tahap_review' => ProposalReview::STAGE_MONEV,
            ])
            ->assertSessionHasErrors('tahap_review');

        // 2. Penugasan tahap Proposal (otomatis terdeteksi)
        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.assign-reviewer', $proposal), [
                'reviewer_id' => $this->reviewerIndependenA->id,
            ])
            ->assertSessionHas('success');

        $proposalReview = ProposalReview::where('proposal_id', $proposal->id)
            ->where('tahap_review', ProposalReview::STAGE_PROPOSAL)
            ->firstOrFail();

        $this->assertEquals('menunggu', $proposalReview->status_review);
        $this->assertFalse($proposalReview->persetujuan_komitmen);
        $this->assertEquals('sedang_direview', $proposal->fresh()->status);

        // Duplikasi aktif pada tahap yang sama ditolak
        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.assign-reviewer', $proposal), [
                'reviewer_id' => $this->reviewerIndependenA->id,
                'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            ])
            ->assertSessionHasErrors('reviewer_id');

        // 3. Peneliti masuk pelaksanaan dan mengirim Monev -> Admin tugaskan Penilai B (atau A) pada tahap Monev
        $proposal->update(['status' => 'pelaksanaan']);
        $monev = $this->createMonev($proposal, 'terkirim');

        $this->assertEquals(ProposalReview::STAGE_MONEV, $proposal->fresh()->resolveDefaultReviewStage());

        // Penilai A (sama dengan tahap proposal) boleh ditugaskan di tahap Monev sebagai baris terpisah
        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.assign-reviewer', $proposal), [
                'reviewer_id' => $this->reviewerIndependenA->id,
            ])
            ->assertSessionHas('success');

        $this->assertEquals('proses_penilaian', $monev->fresh()->status_monev);
        $this->assertDatabaseHas('proposal_reviews', [
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewerIndependenA->id,
            'tahap_review' => ProposalReview::STAGE_MONEV,
            'status_review' => ProposalReview::STATUS_MENUNGGU,
        ]);

        // 4. Peneliti mengirim Laporan Akhir -> Admin tugaskan Penilai B pada tahap Laporan Akhir
        $finalReport = ProposalFinalReport::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->ketuaMultiRole->id,
            'status_laporan' => 'terkirim',
            'tanggal_penyerahan' => now(),
        ]);

        $this->assertEquals(ProposalReview::STAGE_FINAL_REPORT, $proposal->fresh()->resolveDefaultReviewStage());

        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.assign-reviewer', $proposal), [
                'reviewer_id' => $this->reviewerIndependenB->id,
                'tahap_review' => ProposalReview::STAGE_FINAL_REPORT,
            ])
            ->assertSessionHas('success');

        $this->assertEquals('dalam_review', $finalReport->fresh()->status_laporan);
        $this->assertEquals(3, ProposalReview::where('proposal_id', $proposal->id)->count());
    }

    public function test_reviewer_can_reject_pending_assignment_with_reason_and_return_proposal_to_unassigned_queue(): void
    {
        $proposal = $this->createProposal('penelitian');

        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.assign-reviewer', $proposal), [
                'reviewer_id' => $this->reviewerIndependenA->id,
            ])
            ->assertSessionHas('success');

        $review = ProposalReview::where('proposal_id', $proposal->id)->firstOrFail();

        // Penilai lain tidak boleh menolak (403)
        $this->actingAs($this->reviewerIndependenB)
            ->post(route('reviewer.reviews.reject', $review), [
                'alasan_penolakan' => 'Bukan penugasan saya.',
            ])
            ->assertStatus(403);

        // Alasan kosong atau terlalu pendek ditolak validasi
        $this->actingAs($this->reviewerIndependenA)
            ->post(route('reviewer.reviews.reject', $review), [
                'alasan_penolakan' => 'Sibuk',
            ])
            ->assertSessionHasErrors('alasan_penolakan');

        // Tolak penugasan dengan alasan jelas
        $alasan = 'Sedang menjalankan tugas kedinasan di luar kota selama dua pekan.';
        $rejectResponse = $this->actingAs($this->reviewerIndependenA)
            ->post(route('reviewer.reviews.reject', $review), [
                'alasan_penolakan' => $alasan,
            ]);

        $rejectResponse->assertRedirect(route('reviewer.dashboard'));
        $rejectResponse->assertSessionHas('success');

        $review->refresh();
        $this->assertEquals(ProposalReview::STATUS_DITOLAK, $review->status_review);
        $this->assertEquals($alasan, $review->alasan_penolakan);
        $this->assertNotNull($review->ditolak_review_at);
        $this->assertFalse($review->persetujuan_komitmen);

        // Proposal otomatis kembali ke status diajukan dan muncul di tab Belum Ditugaskan Admin
        $this->assertEquals('diajukan', $proposal->fresh()->status);

        $adminBelum = $this->actingAs($this->admin)
            ->get(route('admin.penelitian.index', ['tab' => 'belum_ditugaskan']));
        $adminBelum->assertStatus(200);
        $adminBelum->assertSee($proposal->kode_usulan);
        $adminBelum->assertSee('Ditolak Penilai');
        $adminBelum->assertSee($alasan);

        // Penugasan yang sudah ditolak tidak bisa disetujui ulang atau dinilai
        $this->actingAs($this->reviewerIndependenA)
            ->post(route('reviewer.reviews.agree', $review), [
                'persetujuan_komitmen' => '1',
            ])
            ->assertSessionHas('error');

        $showRejected = $this->actingAs($this->reviewerIndependenA)
            ->get(route('reviewer.reviews.show', $review));
        $showRejected->assertStatus(200);
        $showRejected->assertSee('Penugasan Penilaian Telah Ditolak');
        $showRejected->assertSee($alasan);

        // Admin dapat menugaskan Penilai pengganti
        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.assign-reviewer', $proposal), [
                'reviewer_id' => $this->reviewerIndependenB->id,
            ])
            ->assertSessionHas('success');

        $this->assertEquals('sedang_direview', $proposal->fresh()->status);
    }

    public function test_rejecting_one_of_two_active_reviewers_keeps_proposal_in_sedang_direview(): void
    {
        $proposal = $this->createProposal('penelitian');

        $this->actingAs($this->admin)->post(route('admin.penelitian.assign-reviewer', $proposal), [
            'reviewer_id' => $this->reviewerIndependenA->id,
        ]);
        $this->actingAs($this->admin)->post(route('admin.penelitian.assign-reviewer', $proposal), [
            'reviewer_id' => $this->reviewerIndependenB->id,
        ]);

        $reviewA = ProposalReview::where('proposal_id', $proposal->id)
            ->where('reviewer_id', $this->reviewerIndependenA->id)
            ->firstOrFail();

        $this->actingAs($this->reviewerIndependenA)
            ->post(route('reviewer.reviews.reject', $reviewA), [
                'alasan_penolakan' => 'Bidang kepakaran kurang sesuai dengan topik usulan.',
            ])
            ->assertRedirect(route('reviewer.dashboard'));

        // Karena Penilai B masih aktif, status proposal tetap sedang_direview
        $this->assertEquals('sedang_direview', $proposal->fresh()->status);
    }

    public function test_reviewer_cannot_reject_assignment_after_approving_it(): void
    {
        $proposal = $this->createProposal('penelitian');

        $this->actingAs($this->admin)->post(route('admin.penelitian.assign-reviewer', $proposal), [
            'reviewer_id' => $this->reviewerIndependenA->id,
        ]);

        $review = ProposalReview::where('proposal_id', $proposal->id)->firstOrFail();

        // Penilai menyetujui kesediaan terlebih dahulu
        $this->actingAs($this->reviewerIndependenA)
            ->post(route('reviewer.reviews.agree', $review), [
                'persetujuan_komitmen' => '1',
            ])
            ->assertRedirect(route('reviewer.reviews.show', $review));

        // Setelah disetujui, aksi Tolak Penugasan harus ditolak sistem
        $rejectAfterAgree = $this->actingAs($this->reviewerIndependenA)
            ->post(route('reviewer.reviews.reject', $review), [
                'alasan_penolakan' => 'Berubah pikiran setelah menyetujui penugasan.',
            ]);

        $rejectAfterAgree->assertRedirect(route('reviewer.reviews.show', $review));
        $rejectAfterAgree->assertSessionHas('error');

        $review->refresh();
        $this->assertEquals(ProposalReview::STATUS_MENUNGGU, $review->status_review);
        $this->assertNull($review->ditolak_review_at);
    }

    public function test_rejecting_monev_and_final_report_assignments_reverts_their_stage_status(): void
    {
        $proposal = $this->createProposal('penelitian', ['status' => 'pelaksanaan']);
        $monev = $this->createMonev($proposal, 'terkirim');

        // Tugaskan Monev -> status_monev jadi proses_penilaian
        $this->actingAs($this->admin)->post(route('admin.penelitian.assign-reviewer', $proposal), [
            'reviewer_id' => $this->reviewerIndependenA->id,
            'tahap_review' => ProposalReview::STAGE_MONEV,
        ]);
        $this->assertEquals('proses_penilaian', $monev->fresh()->status_monev);

        $monevReview = ProposalReview::where('proposal_id', $proposal->id)
            ->where('tahap_review', ProposalReview::STAGE_MONEV)
            ->firstOrFail();

        // Tolak penugasan Monev -> status_monev kembali ke terkirim
        $this->actingAs($this->reviewerIndependenA)
            ->post(route('reviewer.reviews.reject', $monevReview), [
                'alasan_penolakan' => 'Jadwal bentrok dengan kegiatan akreditasi prodi.',
            ])
            ->assertRedirect(route('reviewer.dashboard'));

        $this->assertEquals('terkirim', $monev->fresh()->status_monev);

        // Uji tahap Laporan Akhir
        $finalReport = ProposalFinalReport::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->ketuaMultiRole->id,
            'status_laporan' => 'terkirim',
            'tanggal_penyerahan' => now(),
        ]);

        $this->actingAs($this->admin)->post(route('admin.penelitian.assign-reviewer', $proposal), [
            'reviewer_id' => $this->reviewerIndependenB->id,
            'tahap_review' => ProposalReview::STAGE_FINAL_REPORT,
        ]);
        $this->assertEquals('dalam_review', $finalReport->fresh()->status_laporan);

        $finalReview = ProposalReview::where('proposal_id', $proposal->id)
            ->where('tahap_review', ProposalReview::STAGE_FINAL_REPORT)
            ->firstOrFail();

        $this->actingAs($this->reviewerIndependenB)
            ->post(route('reviewer.reviews.reject', $finalReview), [
                'alasan_penolakan' => 'Sedang cuti dinas sehingga tidak dapat menelaah tepat waktu.',
            ])
            ->assertRedirect(route('reviewer.dashboard'));

        $this->assertEquals('terkirim', $finalReport->fresh()->status_laporan);
    }
}
