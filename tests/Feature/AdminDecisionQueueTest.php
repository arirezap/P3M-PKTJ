<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminDecisionQueueTest extends TestCase
{
    use RefreshDatabase;

    protected Prodi $prodi;

    protected User $admin;

    protected User $dosen;

    protected User $reviewer1;

    protected User $reviewer2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
            'status_aktif' => true,
        ]);

        $this->admin = User::factory()->create(['role' => 'admin', 'roles' => ['admin'], 'status_aktif' => true]);
        $this->dosen = User::factory()->create(['role' => 'dosen', 'roles' => ['dosen'], 'prodi_id' => $this->prodi->id, 'status_aktif' => true]);
        $this->reviewer1 = User::factory()->create(['role' => 'reviewer', 'roles' => ['reviewer'], 'prodi_id' => $this->prodi->id, 'status_aktif' => true]);
        $this->reviewer2 = User::factory()->create(['role' => 'reviewer', 'roles' => ['reviewer'], 'prodi_id' => $this->prodi->id, 'status_aktif' => true]);
    }

    protected function createProposal(array $overrides = []): Proposal
    {
        return Proposal::create(array_merge([
            'kode_usulan' => 'PRP-61-'.uniqid(),
            'jenis' => 'penelitian',
            'judul' => 'Analisis Keselamatan Jalan Berbasis Sensor',
            'abstrak' => 'Abstrak pengujian keputusan admin.',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 15000000,
            'status' => 'diajukan',
        ], $overrides));
    }

    public function test_admin_can_assign_two_reviewers_and_waits_for_both_before_decision_queue(): void
    {
        $proposal = $this->createProposal();

        $assignRes = $this->actingAs($this->admin)->post(route('admin.proposals.assign-reviewer', $proposal), [
            'reviewer_id' => $this->reviewer1->id,
            'reviewer_id_2' => $this->reviewer2->id,
            'tahap_review' => 'proposal',
            'batas_waktu_review' => now()->addDays(10)->toDateString(),
        ]);

        $assignRes->assertRedirect();
        $this->assertDatabaseCount('proposal_reviews', 2);
        $this->assertEquals('sedang_direview', $proposal->fresh()->status);

        $review1 = ProposalReview::where('reviewer_id', $this->reviewer1->id)->firstOrFail();
        $review2 = ProposalReview::where('reviewer_id', $this->reviewer2->id)->firstOrFail();

        $this->actingAs($this->reviewer1)->post(route('reviewer.reviews.agree', $review1), ['persetujuan_komitmen' => '1'])->assertRedirect();
        $this->actingAs($this->reviewer2)->post(route('reviewer.reviews.agree', $review2), ['persetujuan_komitmen' => '1'])->assertRedirect();

        // Reviewer 1 selesai menilai dengan rekomendasi revisi -> belum mengubah status proposal & belum masuk antrean keputusan
        $this->actingAs($this->reviewer1)->put(route('reviewer.reviews.update', $review1), [
            'kriteria_1' => 6,
            'kriteria_2' => 5,
            'kriteria_3' => 6,
            'kriteria_4' => 5,
            'kriteria_5' => 6,
            'catatan_reviewer' => 'Perbaiki metode penelitian agar lebih terukur.',
            'rekomendasi' => 'revisi',
            'persetujuan_komitmen' => '1',
            'konfirmasi_hasil' => 'setuju',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertEquals('sedang_direview', $proposal->fresh()->status);
        $this->assertFalse($proposal->fresh()->isStageAwaitingDecision(ProposalReview::STAGE_PROPOSAL));

        $queueBefore = $this->actingAs($this->admin)->get(route('admin.proposals.index', ['tab' => 'menunggu_keputusan']));
        $queueBefore->assertOk()->assertSee('Belum ada data usulan yang sesuai');

        // Reviewer 2 selesai menilai -> sekarang masuk antrean Menunggu Keputusan Admin
        $this->actingAs($this->reviewer2)->put(route('reviewer.reviews.update', $review2), [
            'kriteria_1' => 7,
            'kriteria_2' => 6,
            'kriteria_3' => 6,
            'kriteria_4' => 6,
            'kriteria_5' => 7,
            'catatan_reviewer' => 'Sudah sangat baik dan layak didanai.',
            'rekomendasi' => 'diterima',
            'persetujuan_komitmen' => '1',
            'konfirmasi_hasil' => 'setuju',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertTrue($proposal->fresh()->isStageAwaitingDecision(ProposalReview::STAGE_PROPOSAL));
        $queueAfter = $this->actingAs($this->admin)->get(route('admin.proposals.index', ['tab' => 'menunggu_keputusan']));
        $queueAfter->assertOk()->assertSee($proposal->kode_usulan)->assertSee('Tetapkan Keputusan');
    }

    public function test_admin_decision_for_proposal_requires_deadline_on_revision_and_supports_accept_reject(): void
    {
        $proposal = $this->createProposal(['status' => 'sedang_direview']);
        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer1->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_SELESAI,
            'total_skor' => 550,
            'rekomendasi' => 'revisi',
            'catatan_reviewer' => 'Lengkapi daftar pustaka.',
            'persetujuan_komitmen' => true,
        ]);

        // Revisi tanpa batas_waktu_revisi ditolak
        $invalidRev = $this->actingAs($this->admin)->post(route('admin.proposals.decide', $proposal), [
            'tahap' => 'proposal',
            'keputusan' => 'revisi',
        ]);
        $invalidRev->assertSessionHasErrors('batas_waktu_revisi');

        // Revisi dengan tanggal valid -> status revisi & simpan batas_waktu_revisi
        $deadline = now()->addDays(7)->toDateString();
        $this->actingAs($this->admin)->post(route('admin.proposals.decide', $proposal), [
            'tahap' => 'proposal',
            'keputusan' => 'revisi',
            'batas_waktu_revisi' => $deadline,
            'catatan_admin' => 'Harap lengkapi daftar pustaka.',
        ])->assertRedirect();

        $proposal->refresh();
        $this->assertEquals('revisi', $proposal->status);
        $this->assertEquals($deadline, $proposal->batas_waktu_revisi?->toDateString());
        $this->assertNotNull($proposal->keputusan_proposal_at);

        // Dosen unggah revisi -> membuka kembali penugasan penilai tahap proposal
        $this->actingAs($this->dosen)->post(route('dosen.proposals.upload-revision', $proposal), [
            'file_revisi' => UploadedFile::fake()->create('revisi.pdf', 300, 'application/pdf'),
        ])->assertRedirect();

        $proposal->refresh();
        $this->assertEquals('sedang_direview', $proposal->status);
        $this->assertNull($proposal->batas_waktu_revisi);
        $this->assertEquals(
            ProposalReview::STATUS_PROSES,
            ProposalReview::where('proposal_id', $proposal->id)->firstOrFail()->status_review
        );

        // Penilai menyelesaikan ulang -> Admin memutuskan Diterima -> sinkron ke Portal Publik
        ProposalReview::where('proposal_id', $proposal->id)->update(['status_review' => ProposalReview::STATUS_SELESAI]);
        $this->actingAs($this->admin)->post(route('admin.proposals.decide', $proposal), [
            'tahap' => 'proposal',
            'keputusan' => 'diterima',
            'catatan_admin' => 'Disetujui untuk didanai.',
        ])->assertRedirect();

        $this->assertEquals('diterima', $proposal->fresh()->status);
        $this->assertDatabaseHas('researches', ['proposal_id' => $proposal->id]);
    }

    public function test_monev_and_final_report_follow_decision_queue_and_auto_archive_on_accept(): void
    {
        $proposal = $this->createProposal(['status' => 'diterima']);
        $monev = ProposalMonev::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '75%',
            'publikasi_ilmiah' => 'submitted',
            'pemakalah_ilmiah' => 'mengirim_abstrak',
            'hki' => 'penyiapan_dokumen',
            'teknologi_tepat_guna' => 'desain_alat',
            'produk_purwarupa' => 'prototipe_awal',
            'buku_ajar' => 'draf_naskah',
            'kegiatan_terlaksana' => 'Pelaksanaan penelitian berjalan sesuai rencana.',
            'kesesuaian_waktu' => 'Sesuai jadwal.',
            'kesesuaian_metode' => 'Metode sesuai.',
            'kesesuaian_personalia' => 'Tim lengkap.',
            'kesesuaian_anggaran' => 'Serapan sesuai.',
            'kesesuaian_sarpras' => 'Sarpras tersedia.',
            'kesesuaian_target' => 'Target tercapai.',
            'status_monev' => 'proses_penilaian',
        ]);
        $monevReview = ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer1->id,
            'tahap_review' => ProposalReview::STAGE_MONEV,
            'status_review' => ProposalReview::STATUS_PROSES,
            'persetujuan_komitmen' => true,
            'disetujui_review_at' => now(),
        ]);

        $this->actingAs($this->reviewer1)->put(route('reviewer.reviews.monev.update', $monevReview), [
            'monev_1' => 6, 'monev_2' => 6, 'monev_3' => 6, 'monev_4' => 6,
            'monev_5' => 6, 'monev_6' => 6, 'monev_7' => 6,
            'catatan_reviewer' => 'Capaian Monev berjalan baik sesuai rencana.',
            'konfirmasi_hasil' => 'setuju',
        ])->assertRedirect();

        $this->assertEquals('menunggu_keputusan', $monev->fresh()->status_monev);

        $this->actingAs($this->admin)->post(route('admin.proposals.decide', $proposal), [
            'tahap' => 'monev',
            'keputusan' => 'diterima',
            'catatan_admin' => 'Monev disetujui, lanjut ke Laporan Akhir.',
        ])->assertRedirect();

        $this->assertEquals('dinilai', $monev->fresh()->status_monev);
        $this->assertEquals('pelaksanaan', $proposal->fresh()->status);

        // Tahap Laporan Akhir
        $finalReport = ProposalFinalReport::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'status_laporan' => 'dalam_review',
        ]);
        $reportReview = ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer1->id,
            'tahap_review' => ProposalReview::STAGE_FINAL_REPORT,
            'status_review' => ProposalReview::STATUS_PROSES,
            'persetujuan_komitmen' => true,
            'disetujui_review_at' => now(),
        ]);

        $this->actingAs($this->reviewer1)->put(route('reviewer.reviews.final-report.update', $reportReview), [
            'kriteria_1' => 7, 'kriteria_2' => 7, 'kriteria_3' => 6, 'kriteria_4' => 7,
            'rekomendasi' => 'diterima',
            'catatan_reviewer' => 'Laporan akhir sangat lengkap dan layak diterima.',
            'konfirmasi_hasil' => 'setuju',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertEquals('menunggu_keputusan', $finalReport->fresh()->status_laporan);
        $this->assertEquals('pelaksanaan', $proposal->fresh()->status);

        $this->actingAs($this->admin)->post(route('admin.proposals.decide', $proposal), [
            'tahap' => 'laporan_akhir',
            'keputusan' => 'diterima',
            'catatan_admin' => 'Laporan akhir disetujui dan diarsipkan.',
        ])->assertRedirect();

        $this->assertEquals('diterima', $finalReport->fresh()->status_laporan);
        $this->assertEquals('archive', $proposal->fresh()->status);
        $this->assertDatabaseHas('researches', ['proposal_id' => $proposal->id, 'status' => 'Selesai']);
    }

    public function test_overdue_active_review_displays_red_badge_in_assigned_tab(): void
    {
        $proposal = $this->createProposal(['status' => 'sedang_direview']);
        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer1->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_PROSES,
            'persetujuan_komitmen' => true,
            'batas_waktu_review' => now()->subDays(3)->toDateString(),
        ]);

        $res = $this->actingAs($this->admin)->get(route('admin.proposals.index', ['tab' => 'sedang_ditugaskan']));
        $res->assertOk()
            ->assertSee($proposal->kode_usulan)
            ->assertSee('Terlambat 3 hari')
            ->assertSee('Lewat Batas Waktu Penilaian');
    }
}
